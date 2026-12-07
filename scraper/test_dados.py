"""python -m unittest discover -s scraper"""
import subprocess
import tempfile
import unittest
from pathlib import Path

from dados import escrever_php, juntar, vazio


def provincia(**extra):
    base = {
        "it_id_provincia": 11, "vc_nome": "LUANDA", "vc_capital": "Nenhuma capital definida",
        "vc_linguas": "Português", "vc_etnias": "Ambundu", "vc_extensao": "18.826 km²",
        "vc_densidade_populacional": "00", "vc_data_fundacao_provincia": "25-01-1576",
        "vc_governador": {"vc_nome": "Governador A", "vc_data_nomeacao": "31/10/2024", "vc_imagem": "a.jpg"},
        "vc_vice_governadores": [{"vc_nome": "Vice A", "vc_setor": "S", "vc_data_nomeacao": "", "vc_imagem": ""}],
        "it_numero_municipios": 1,
        "municipalities": [{"vc_nome": "BELAS", "vc_comunas": ["Benfica"], "it_numero_comunas": 1,
                            "vc_distritos": [], "it_numero_distritos": 0, "vc_data_fundacao": "",
                            "vc_administrador": "Administrador A"}],
    }
    base.update(extra)
    return base


class JuntarTest(unittest.TestCase):
    def test_vazios(self):
        for v in ["", "00", "000", "Sem informação", "00 km²", "0 km²", "Nenhuma capital definida", None, []]:
            self.assertTrue(vazio(v), v)
        self.assertFalse(vazio("716 335"))

    def test_valor_novo_ganha_e_vazio_nao_apaga(self):
        antiga = provincia()
        nova = provincia(vc_capital="INGOMBOTA", vc_extensao="00 km²", vc_densidade_populacional="8 816 297",
                         municipalities=[{"vc_nome": "BELAS", "vc_comunas": ["Ramiros"], "vc_distritos": [],
                                          "vc_data_fundacao": "", "vc_administrador": ""}])
        [p] = juntar([antiga], [nova])
        self.assertEqual(p["vc_capital"], "INGOMBOTA")
        self.assertEqual(p["vc_extensao"], "18.826 km²")
        self.assertEqual(p["vc_densidade_populacional"], "8 816 297")
        m = p["municipalities"][0]
        self.assertEqual(m["vc_administrador"], "Administrador A")
        self.assertEqual(m["vc_comunas"], ["Ramiros", "Benfica"])
        self.assertEqual(m["it_numero_comunas"], 2)

    def test_governador_novo_substitui_e_sem_governador_mantem(self):
        nova = provincia(vc_governador={"vc_nome": "Governador B", "vc_data_nomeacao": "", "vc_imagem": ""})
        self.assertEqual(juntar([provincia()], [nova])[0]["vc_governador"]["vc_nome"], "Governador B")
        self.assertEqual(juntar([provincia()], [nova])[0]["vc_governador"]["vc_imagem"], "")
        sem = provincia(vc_governador={"vc_nome": "", "vc_data_nomeacao": "", "vc_imagem": ""}, vc_vice_governadores=[])
        p = juntar([provincia()], [sem])[0]
        self.assertEqual(p["vc_governador"]["vc_nome"], "Governador A")
        self.assertEqual(len(p["vc_vice_governadores"]), 1)

    def test_provincias_e_municipios_que_desaparecem_ficam(self):
        outra = provincia(it_id_provincia=1, vc_nome="BENGO")
        nova = provincia(municipalities=[])
        r = juntar([outra, provincia()], [nova])
        self.assertEqual([p["vc_nome"] for p in r], ["BENGO", "LUANDA"])
        self.assertEqual(r[1]["municipalities"][0]["vc_nome"], "BELAS")

    def test_php_valido_com_acentos_e_aspas(self):
        p = provincia(vc_etnias="D'Ambundu \\ teste",
                      municipalities=[{"vc_nome": "X", "vc_comunas": ["Vila Flôr"], "vc_distritos": [],
                                       "vc_data_fundacao": "", "vc_administrador": ""}])
        with tempfile.TemporaryDirectory() as tmp:
            f = Path(tmp) / "d.php"
            escrever_php([p], f)
            out = subprocess.run(["php", "-r", f"include '{f}'; echo $provinces[0]['vc_etnias'], '|', $provinces[0]['municipalities'][0]['vc_comunas'][0];"],
                                 capture_output=True, text=True)
        self.assertEqual(out.stdout, "D'Ambundu \\ teste|Vila Flôr", out.stderr)


if __name__ == "__main__":
    unittest.main()
