"""
Gravação dos dados recolhidos pelo scraper (database/data/).

- juntar(): combina uma recolha nova com os dados que já existem. Um valor
  novo só substitui o antigo se não estiver vazio — as fontes oficiais
  deixam por vezes de publicar campos (ex.: administradores municipais) e
  isso não deve apagar o que já se sabia. As listas de comunas e distritos
  são unidas; províncias e municípios que deixem de aparecer mantêm-se.
- escrever_json() / escrever_php(): os dois formatos de saída. O PHP é
  gerado com strings correctamente escapadas (UTF-8, aspas, barras).

É a mesma regra que o AngolaGeoDataSeeder aplica ao importar para a BD.
"""
import json
import re
from pathlib import Path

VAZIOS = {"", "-", "0", "00", "000", "sem informação", "sem informação km²", "nenhuma capital definida"}


def vazio(valor) -> bool:
    if valor is None:
        return True
    if isinstance(valor, (list, dict)):
        return len(valor) == 0
    texto = str(valor).strip()
    return texto.lower() in VAZIOS or re.fullmatch(r"0+\s*km²", texto) is not None


def _preencher(novo: dict, antigo: dict, campos) -> dict:
    """Copia de `antigo` os campos que vêm vazios em `novo`."""
    resultado = dict(novo)
    for campo in campos:
        if vazio(resultado.get(campo)) and not vazio(antigo.get(campo)):
            resultado[campo] = antigo[campo]
    return resultado


def _chave(nome) -> str:
    return str(nome or "").strip().upper()


def _unir_listas(nova: list, antiga: list) -> list:
    vistos = {_chave(x) for x in nova}
    return list(nova) + [x for x in antiga if _chave(x) not in vistos]


def _mesma_pessoa(a: dict, b: dict) -> bool:
    return _chave(a.get("vc_nome")) == _chave(b.get("vc_nome"))


def _juntar_governador(novo: dict, antigo: dict) -> dict:
    novo, antigo = novo or {}, antigo or {}
    if vazio(novo.get("vc_nome")):
        return antigo or novo
    if _mesma_pessoa(novo, antigo):
        return _preencher(novo, antigo, ["vc_data_nomeacao", "vc_imagem"])
    return novo


def _juntar_vices(novos: list, antigos: list) -> list:
    if not novos:
        return antigos or []
    por_nome = {_chave(v.get("vc_nome")): v for v in antigos or []}
    return [
        _preencher(v, por_nome.get(_chave(v.get("vc_nome")), {}), ["vc_setor", "vc_data_nomeacao", "vc_imagem"])
        for v in novos
    ]


def _juntar_municipio(novo: dict, antigo: dict) -> dict:
    m = _preencher(novo, antigo, ["vc_data_fundacao", "vc_administrador"])
    m["vc_comunas"] = _unir_listas(novo.get("vc_comunas") or [], antigo.get("vc_comunas") or [])
    m["vc_distritos"] = _unir_listas(novo.get("vc_distritos") or [], antigo.get("vc_distritos") or [])
    m["it_numero_comunas"] = len(m["vc_comunas"])
    m["it_numero_distritos"] = len(m["vc_distritos"])
    return m


def _juntar_provincia(nova: dict, antiga: dict) -> dict:
    p = _preencher(nova, antiga, [
        "vc_capital", "vc_linguas", "vc_densidade_populacional",
        "vc_data_fundacao_provincia", "vc_extensao", "vc_etnias",
    ])
    p["vc_governador"] = _juntar_governador(nova.get("vc_governador"), antiga.get("vc_governador"))
    p["vc_vice_governadores"] = _juntar_vices(nova.get("vc_vice_governadores") or [], antiga.get("vc_vice_governadores") or [])

    antigos = {_chave(m["vc_nome"]): m for m in antiga.get("municipalities") or []}
    municipios = [_juntar_municipio(m, antigos.pop(_chave(m["vc_nome"]), {})) for m in nova.get("municipalities") or []]
    municipios += [_juntar_municipio(m, {}) for m in antigos.values()]  # deixaram de aparecer: ficam
    p["municipalities"] = municipios
    p["it_numero_municipios"] = len(municipios)
    return p


def juntar(antigas: list, novas: list) -> list:
    """Junta duas listas de províncias (formato de angola_municipios.json)."""
    por_id = {p["it_id_provincia"]: p for p in antigas or []}
    resultado = [_juntar_provincia(p, por_id.pop(p["it_id_provincia"], {})) for p in novas]
    resultado += list(por_id.values())
    return sorted(resultado, key=lambda p: p["it_id_provincia"])


def ler_json(caminho: Path) -> list:
    if not caminho.is_file():
        return []
    try:
        return json.loads(caminho.read_text(encoding="utf-8")).get("provinces", [])
    except (ValueError, AttributeError):
        return []


def escrever_json(provincias: list, caminho: Path) -> None:
    with open(caminho, "w", encoding="utf-8") as f:
        json.dump({"provinces": provincias}, f, ensure_ascii=False, indent=4)


def _php(valor, nivel: int = 0) -> str:
    """Converte um valor Python num literal PHP (strings em aspas simples escapadas)."""
    if isinstance(valor, bool):
        return "true" if valor else "false"
    if isinstance(valor, int):
        return str(valor)
    if valor is None:
        return "null"
    if isinstance(valor, str):
        return "'" + valor.replace("\\", "\\\\").replace("'", "\\'") + "'"
    pad, pad_dentro = "    " * nivel, "    " * (nivel + 1)
    if isinstance(valor, list):
        if all(isinstance(x, str) for x in valor):
            return "[" + ", ".join(_php(x) for x in valor) + "]"
        return "[\n" + ",\n".join(pad_dentro + _php(x, nivel + 1) for x in valor) + "\n" + pad + "]"
    if isinstance(valor, dict):
        if all(not isinstance(v, (list, dict)) for v in valor.values()):
            return "[" + ", ".join(f"{_php(k)} => {_php(v)}" for k, v in valor.items()) + "]"
        linhas = [f"{pad_dentro}{_php(k)} => {_php(v, nivel + 1)}" for k, v in valor.items()]
        return "[\n" + ",\n".join(linhas) + "\n" + pad + "]"
    raise TypeError(f"Tipo não suportado: {type(valor)}")


def escrever_php(provincias: list, caminho: Path) -> None:
    with open(caminho, "w", encoding="utf-8") as f:
        f.write("<?php\n\n// Este arquivo é gerado automaticamente pelo script de scraping (scraper/app.py)\n")
        f.write("$provinces = " + _php(provincias) + ";\n")
