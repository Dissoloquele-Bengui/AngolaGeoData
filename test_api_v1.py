"""
TESTES DE INTEGRAÇÃO API V1 - GERADO AUTOMATICAMENTE
Requisitos: pip install requests colorama
Uso:
  python test_api_v1.py
  # Ou com credenciais custom:
  API_BASE_URL=http://localhost:8000/api/v1 ADMIN_EMAIL=admin@x.com ADMIN_PASSWORD=secret python test_api_v1.py
"""
import sys
import os
import time
from colorama import init

init(autoreset=True)

class C:
    HEADER  = '\033[95m'
    BLUE    = '\033[94m'
    CYAN    = '\033[96m'
    GREEN   = '\033[92m'
    WARN    = '\033[93m'
    FAIL    = '\033[91m'
    END     = '\033[0m'
    BOLD    = '\033[1m'

BASE_URL       = os.getenv("API_BASE_URL",    "http://localhost:8000/api/v1")
ADMIN_EMAIL    = os.getenv("ADMIN_EMAIL",     "admin@example.com")
ADMIN_PASSWORD = os.getenv("ADMIN_PASSWORD",  "password")


class ApiTester:
    def __init__(self, base_url: str):
        self.base_url    = base_url.rstrip('/')
        self.session     = None
        self.token       = None
        self.results     = []
        self.created_ids = {}  # { 'snake_case': id }

    def _session(self):
            if not self.session:
                import requests
                self.session = requests.Session()
                # Forçar o Laravel a responder em JSON
                self.session.headers.update({
                    "Accept": "application/json",
                    "Content-Type": "application/json"
                })
            return self.session

    # ── Autenticação ─────────────────────────────────────────────────────────

    def login(self) -> bool:
        url = f"{self.base_url}/auth/login"
        try:
            resp = self._session().post(url, json={
                "email":    ADMIN_EMAIL,
                "password": ADMIN_PASSWORD,
            })
            if resp.status_code == 200:
                data  = resp.json()
                token = (
                    data.get('token')
                    or data.get('access_token')
                    or (data.get('data') or {}).get('token')
                )
                if token:
                    self._session().headers.update({"Authorization": f"Bearer {token}"})
                    print(f"{C.GREEN}✔ Login OK ({ADMIN_EMAIL}){C.END}")
                    return True
                print(f"{C.FAIL}✖ Token não encontrado na resposta: {data}{C.END}")
                return False
            print(f"{C.FAIL}✖ Login falhou [{resp.status_code}] — verifica ADMIN_EMAIL/ADMIN_PASSWORD{C.END}")
            try:
                print(f"   Resposta: {resp.json()}")
            except Exception:
                pass
            return False
        except Exception as e:
            print(f"{C.FAIL}✖ Erro de ligação: {e}{C.END}")
            return False

    # ── Executor de endpoint ──────────────────────────────────────────────────

    def call(
        self,
        method: str,
        label: str,
        path: str,
        data: dict = None,
        expected: int = 200,
    ) -> dict | None:
        url   = f"{self.base_url}/{path.lstrip('/')}"
        start = time.time()
        try:
            s = self._session()
            if   method == 'GET':    resp = s.get(url)
            elif method == 'POST':   resp = s.post(url, json=data)
            elif method == 'PATCH':  resp = s.patch(url, json=data)
            elif method == 'DELETE': resp = s.delete(url)
            else: raise ValueError(f"Método {method} não suportado")

            elapsed = time.time() - start
            ok      = resp.status_code == expected
            icon    = "✔" if ok else "✖"
            color   = C.GREEN if ok else C.FAIL

            print(f"   {color}{icon} [{resp.status_code}] {label} ({elapsed:.2f}s){C.END}")

            if not ok:
                self._print_full_error(resp, label, path, method, data)

            self.results.append({'label': label, 'ok': ok, 'status': resp.status_code})

            if ok:
                try:    return resp.json()
                except: return {}
            return None

        except Exception as e:
            print(f"   {C.FAIL}✖ [EXC] {label}: {e}{C.END}")
            self.results.append({'label': label, 'ok': False, 'status': 'ERR'})
            return None

    # ── Extracção de ID ───────────────────────────────────────────────────────
    def _print_full_error(self, resp, label, path, method, data):
        """
        Mostra o erro completo (sem cortar) e, se APP_DEBUG=true no Laravel,
        extrai exception/file/line/trace do JSON de debug. Grava sempre a
        resposta bruta em errors/<label>_<path>.log para inspecção posterior.
        """
        content_type = resp.headers.get('Content-Type', '')

        body_json = None
        if 'application/json' in content_type:
            try:
                body_json = resp.json()
            except Exception:
                body_json = None

        if body_json:
            msg       = body_json.get('message', '(sem mensagem)')
            exception = body_json.get('exception')
            file_     = body_json.get('file')
            line_     = body_json.get('line')
            trace     = body_json.get('trace')

            print(f"      {C.WARN}↳ Mensagem: {msg}{C.END}")
            if exception:
                print(f"      {C.WARN}↳ Exception: {exception}{C.END}")
            if file_:
                print(f"      {C.WARN}↳ Local: {file_}:{line_}{C.END}")
            if trace and isinstance(trace, list):
                print(f"      {C.WARN}↳ Trace (top 5):{C.END}")
                for frame in trace[:5]:
                    fn = frame.get('file', '?')
                    ln = frame.get('line', '?')
                    fu = frame.get('function', '?')
                    cl = frame.get('class', '')
                    print(f"         {cl}{'::' if cl else ''}{fu}() — {fn}:{ln}")
        else:
            snippet = resp.text[:500].replace('\n', ' ')
            print(f"      {C.WARN}↳ [HTML/erro não-JSON, primeiros 500 chars]{C.END}")
            print(f"      {C.WARN}↳ {snippet}{C.END}")

        os.makedirs("errors", exist_ok=True)
        safe_label = label.replace(' ', '_').replace('/', '_')
        safe_path  = path.replace('/', '_')
        filename   = f"errors/{safe_label}__{safe_path}.log"
        with open(filename, 'w', encoding='utf-8') as f:
            f.write(f"MÉTODO: {method}\n")
            f.write(f"URL: {self.base_url}/{path.lstrip('/')}\n")
            f.write(f"STATUS: {resp.status_code}\n")
            f.write(f"PAYLOAD ENVIADO: {data}\n")
            f.write(f"CONTENT-TYPE: {content_type}\n")
            f.write("=" * 60 + "\n")
            f.write(resp.text)
        print(f"      {C.CYAN}↳ Resposta completa gravada em: {filename}{C.END}")

    @staticmethod
    def extract_id(response: dict | None) -> int | None:
        """
        Suporta os formatos:
          {"data": {"id": 1, ...}}        ← Resource do Laravel (controller_api_php.j2)
          {"success": true, "id": 1}      ← formato legacy
          {"id": 1}                       ← resposta plana
        """
        if not response:
            return None
        return (
            (response.get('data') or {}).get('id')
            or response.get('id')
        )


# ─── Testes por entidade ─────────────────────────────────────────────────────

def run_tests():
    print(f"{C.HEADER}{'='*55}{C.END}")
    print(f"{C.HEADER} Testes API v1  →  {BASE_URL}{C.END}")
    print(f"{C.HEADER}{'='*55}{C.END}")

    t = ApiTester(BASE_URL)
    if not t.login():
        sys.exit(1)

    # ─────────────────────────────────────────────────────────────
    # Províncias (geografia/provincia)
    # ─────────────────────────────────────────────────────────────
    print(f"\n{C.BLUE}▶ Províncias{C.END}")
    _base_provincia = "geografia/provincia"

    # 1 — Listar
    t.call('GET', "Listar", f"{_base_provincia}/index")

    # 2 — Dependências FK (antes de criar)
    t.call('GET', "Dependências", f"{_base_provincia}/dependencies")

    # 3 — Criar
    _payload_provincia = {
            "it_codigo": 1,
            "vc_nome": "Teste 2",
        # FKs — usa ID criado anteriormente ou fallback 1
    }
    _res_provincia = t.call(
        'POST', "Criar", f"{_base_provincia}/store",
        data=_payload_provincia, expected=201,
    )
    _id_provincia = t.extract_id(_res_provincia)
    if _id_provincia:
        t.created_ids["provincia"] = _id_provincia
        print(f"      {C.CYAN}↳ ID guardado: {_id_provincia}{C.END}")

    if _id_provincia:
        # 4 — Detalhe
        t.call('GET', "Detalhe", f"{_base_provincia}/show/{_id_provincia}")

        # 5 — Actualizar
        _upd_provincia = {
            "it_codigo": 2,
            "vc_nome": "Actualizado",
        }
        t.call('POST', "Actualizar", f"{_base_provincia}/update/{_id_provincia}", data=_upd_provincia)

        # Exportar
        t.call('GET', "Exportar", f"{_base_provincia}/export?format=xlsx")
        # 7 — Soft delete
        t.call('GET', "Soft Delete", f"{_base_provincia}/destroy/{_id_provincia}", expected=204)

        # 8 — Lixeira
        t.call('GET', "Lixeira", f"{_base_provincia}/trashed")

        # 9 — Restaurar
        t.call('GET', "Restaurar", f"{_base_provincia}/restore/{_id_provincia}")

        # 10 — Purge permanente (descomenta para testar)
        # t.call('GET', "Purge", f"{_base_provincia}/purge/{_id_provincia}")

    # ─────────────────────────────────────────────────────────────
    # Utilizadores (sistema/user)
    # ─────────────────────────────────────────────────────────────
    print(f"\n{C.BLUE}▶ Utilizadores{C.END}")
    _base_user = "sistema/user"

    # 1 — Listar
    t.call('GET', "Listar", f"{_base_user}/index")

    # 2 — Dependências FK (antes de criar)
    t.call('GET', "Dependências", f"{_base_user}/dependencies")

    # 3 — Criar
    _payload_user = {
            "vc_name": "Teste 1",
            "vc_email": "Teste 2",
            "vc_password": "Teste 3",
            "en_status": "active",
        # FKs — usa ID criado anteriormente ou fallback 1
        "it_id_role": t.created_ids.get("role", 1),
    }
    _res_user = t.call(
        'POST', "Criar", f"{_base_user}/store",
        data=_payload_user, expected=201,
    )
    _id_user = t.extract_id(_res_user)
    if _id_user:
        t.created_ids["user"] = _id_user
        print(f"      {C.CYAN}↳ ID guardado: {_id_user}{C.END}")

    if _id_user:
        # 4 — Detalhe
        t.call('GET', "Detalhe", f"{_base_user}/show/{_id_user}")

        # 5 — Actualizar
        _upd_user = {
            "vc_name": "Actualizado",
            "vc_email": "Actualizado",
            "vc_password": "Actualizado",
            "en_status": "active",
        }
        t.call('POST', "Actualizar", f"{_base_user}/update/{_id_user}", data=_upd_user)

        # Exportar
        t.call('GET', "Exportar", f"{_base_user}/export?format=xlsx")
        # 7 — Soft delete
        t.call('GET', "Soft Delete", f"{_base_user}/destroy/{_id_user}", expected=204)

        # 8 — Lixeira
        t.call('GET', "Lixeira", f"{_base_user}/trashed")

        # 9 — Restaurar
        t.call('GET', "Restaurar", f"{_base_user}/restore/{_id_user}")

        # 10 — Purge permanente (descomenta para testar)
        # t.call('GET', "Purge", f"{_base_user}/purge/{_id_user}")

    # ─────────────────────────────────────────────────────────────
    # Municípios (geografia/municipio)
    # ─────────────────────────────────────────────────────────────
    print(f"\n{C.BLUE}▶ Municípios{C.END}")
    _base_municipio = "geografia/municipio"

    # 1 — Listar
    t.call('GET', "Listar", f"{_base_municipio}/index")

    # 2 — Dependências FK (antes de criar)
    t.call('GET', "Dependências", f"{_base_municipio}/dependencies")

    # 3 — Criar
    _payload_municipio = {
            "vc_nome": "Teste 2",
        # FKs — usa ID criado anteriormente ou fallback 1
        "it_id_provincia": t.created_ids.get("provincia", 1),
    }
    _res_municipio = t.call(
        'POST', "Criar", f"{_base_municipio}/store",
        data=_payload_municipio, expected=201,
    )
    _id_municipio = t.extract_id(_res_municipio)
    if _id_municipio:
        t.created_ids["municipio"] = _id_municipio
        print(f"      {C.CYAN}↳ ID guardado: {_id_municipio}{C.END}")

    if _id_municipio:
        # 4 — Detalhe
        t.call('GET', "Detalhe", f"{_base_municipio}/show/{_id_municipio}")

        # 5 — Actualizar
        _upd_municipio = {
            "vc_nome": "Actualizado",
        }
        t.call('POST', "Actualizar", f"{_base_municipio}/update/{_id_municipio}", data=_upd_municipio)

        # Exportar
        t.call('GET', "Exportar", f"{_base_municipio}/export?format=xlsx")
        # 7 — Soft delete
        t.call('GET', "Soft Delete", f"{_base_municipio}/destroy/{_id_municipio}", expected=204)

        # 8 — Lixeira
        t.call('GET', "Lixeira", f"{_base_municipio}/trashed")

        # 9 — Restaurar
        t.call('GET', "Restaurar", f"{_base_municipio}/restore/{_id_municipio}")

        # 10 — Purge permanente (descomenta para testar)
        # t.call('GET', "Purge", f"{_base_municipio}/purge/{_id_municipio}")

    # ─────────────────────────────────────────────────────────────
    # Governadores (geografia/governador)
    # ─────────────────────────────────────────────────────────────
    print(f"\n{C.BLUE}▶ Governadores{C.END}")
    _base_governador = "geografia/governador"

    # 1 — Listar
    t.call('GET', "Listar", f"{_base_governador}/index")

    # 2 — Dependências FK (antes de criar)
    t.call('GET', "Dependências", f"{_base_governador}/dependencies")

    # 3 — Criar
    _payload_governador = {
            "vc_nome": "Teste 2",
        # FKs — usa ID criado anteriormente ou fallback 1
        "it_id_provincia": t.created_ids.get("provincia", 1),
    }
    _res_governador = t.call(
        'POST', "Criar", f"{_base_governador}/store",
        data=_payload_governador, expected=201,
    )
    _id_governador = t.extract_id(_res_governador)
    if _id_governador:
        t.created_ids["governador"] = _id_governador
        print(f"      {C.CYAN}↳ ID guardado: {_id_governador}{C.END}")

    if _id_governador:
        # 4 — Detalhe
        t.call('GET', "Detalhe", f"{_base_governador}/show/{_id_governador}")

        # 5 — Actualizar
        _upd_governador = {
            "vc_nome": "Actualizado",
        }
        t.call('POST', "Actualizar", f"{_base_governador}/update/{_id_governador}", data=_upd_governador)

        # 7 — Soft delete
        t.call('GET', "Soft Delete", f"{_base_governador}/destroy/{_id_governador}", expected=204)

        # 8 — Lixeira
        t.call('GET', "Lixeira", f"{_base_governador}/trashed")

        # 9 — Restaurar
        t.call('GET', "Restaurar", f"{_base_governador}/restore/{_id_governador}")

        # 10 — Purge permanente (descomenta para testar)
        # t.call('GET', "Purge", f"{_base_governador}/purge/{_id_governador}")

    # ─────────────────────────────────────────────────────────────
    # Vice-Governadores (geografia/vice_governador)
    # ─────────────────────────────────────────────────────────────
    print(f"\n{C.BLUE}▶ Vice-Governadores{C.END}")
    _base_vice_governador = "geografia/vice_governador"

    # 1 — Listar
    t.call('GET', "Listar", f"{_base_vice_governador}/index")

    # 2 — Dependências FK (antes de criar)
    t.call('GET', "Dependências", f"{_base_vice_governador}/dependencies")

    # 3 — Criar
    _payload_vice_governador = {
            "vc_nome": "Teste 2",
        # FKs — usa ID criado anteriormente ou fallback 1
        "it_id_provincia": t.created_ids.get("provincia", 1),
    }
    _res_vice_governador = t.call(
        'POST', "Criar", f"{_base_vice_governador}/store",
        data=_payload_vice_governador, expected=201,
    )
    _id_vice_governador = t.extract_id(_res_vice_governador)
    if _id_vice_governador:
        t.created_ids["vice_governador"] = _id_vice_governador
        print(f"      {C.CYAN}↳ ID guardado: {_id_vice_governador}{C.END}")

    if _id_vice_governador:
        # 4 — Detalhe
        t.call('GET', "Detalhe", f"{_base_vice_governador}/show/{_id_vice_governador}")

        # 5 — Actualizar
        _upd_vice_governador = {
            "vc_nome": "Actualizado",
        }
        t.call('POST', "Actualizar", f"{_base_vice_governador}/update/{_id_vice_governador}", data=_upd_vice_governador)

        # 7 — Soft delete
        t.call('GET', "Soft Delete", f"{_base_vice_governador}/destroy/{_id_vice_governador}", expected=204)

        # 8 — Lixeira
        t.call('GET', "Lixeira", f"{_base_vice_governador}/trashed")

        # 9 — Restaurar
        t.call('GET', "Restaurar", f"{_base_vice_governador}/restore/{_id_vice_governador}")

        # 10 — Purge permanente (descomenta para testar)
        # t.call('GET', "Purge", f"{_base_vice_governador}/purge/{_id_vice_governador}")

    # ─────────────────────────────────────────────────────────────
    # Comunas (geografia/comuna)
    # ─────────────────────────────────────────────────────────────
    print(f"\n{C.BLUE}▶ Comunas{C.END}")
    _base_comuna = "geografia/comuna"

    # 1 — Listar
    t.call('GET', "Listar", f"{_base_comuna}/index")

    # 2 — Dependências FK (antes de criar)
    t.call('GET', "Dependências", f"{_base_comuna}/dependencies")

    # 3 — Criar
    _payload_comuna = {
            "vc_nome": "Teste 2",
        # FKs — usa ID criado anteriormente ou fallback 1
        "it_id_municipio": t.created_ids.get("municipio", 1),
    }
    _res_comuna = t.call(
        'POST', "Criar", f"{_base_comuna}/store",
        data=_payload_comuna, expected=201,
    )
    _id_comuna = t.extract_id(_res_comuna)
    if _id_comuna:
        t.created_ids["comuna"] = _id_comuna
        print(f"      {C.CYAN}↳ ID guardado: {_id_comuna}{C.END}")

    if _id_comuna:
        # 4 — Detalhe
        t.call('GET', "Detalhe", f"{_base_comuna}/show/{_id_comuna}")

        # 5 — Actualizar
        _upd_comuna = {
            "vc_nome": "Actualizado",
        }
        t.call('POST', "Actualizar", f"{_base_comuna}/update/{_id_comuna}", data=_upd_comuna)

        # 7 — Soft delete
        t.call('GET', "Soft Delete", f"{_base_comuna}/destroy/{_id_comuna}", expected=204)

        # 8 — Lixeira
        t.call('GET', "Lixeira", f"{_base_comuna}/trashed")

        # 9 — Restaurar
        t.call('GET', "Restaurar", f"{_base_comuna}/restore/{_id_comuna}")

        # 10 — Purge permanente (descomenta para testar)
        # t.call('GET', "Purge", f"{_base_comuna}/purge/{_id_comuna}")

    # ─────────────────────────────────────────────────────────────
    # Distritos (geografia/distrito)
    # ─────────────────────────────────────────────────────────────
    print(f"\n{C.BLUE}▶ Distritos{C.END}")
    _base_distrito = "geografia/distrito"

    # 1 — Listar
    t.call('GET', "Listar", f"{_base_distrito}/index")

    # 2 — Dependências FK (antes de criar)
    t.call('GET', "Dependências", f"{_base_distrito}/dependencies")

    # 3 — Criar
    _payload_distrito = {
            "vc_nome": "Teste 2",
        # FKs — usa ID criado anteriormente ou fallback 1
        "it_id_municipio": t.created_ids.get("municipio", 1),
    }
    _res_distrito = t.call(
        'POST', "Criar", f"{_base_distrito}/store",
        data=_payload_distrito, expected=201,
    )
    _id_distrito = t.extract_id(_res_distrito)
    if _id_distrito:
        t.created_ids["distrito"] = _id_distrito
        print(f"      {C.CYAN}↳ ID guardado: {_id_distrito}{C.END}")

    if _id_distrito:
        # 4 — Detalhe
        t.call('GET', "Detalhe", f"{_base_distrito}/show/{_id_distrito}")

        # 5 — Actualizar
        _upd_distrito = {
            "vc_nome": "Actualizado",
        }
        t.call('POST', "Actualizar", f"{_base_distrito}/update/{_id_distrito}", data=_upd_distrito)

        # 7 — Soft delete
        t.call('GET', "Soft Delete", f"{_base_distrito}/destroy/{_id_distrito}", expected=204)

        # 8 — Lixeira
        t.call('GET', "Lixeira", f"{_base_distrito}/trashed")

        # 9 — Restaurar
        t.call('GET', "Restaurar", f"{_base_distrito}/restore/{_id_distrito}")

        # 10 — Purge permanente (descomenta para testar)
        # t.call('GET', "Purge", f"{_base_distrito}/purge/{_id_distrito}")


    # ─── Resumo ───────────────────────────────────────────────────────────────
    total  = len(t.results)
    passed = sum(1 for r in t.results if r['ok'])
    failed = total - passed
    print(f"\n{C.HEADER}{'='*55}{C.END}")
    print(f" Total: {total}  |  {C.GREEN}Pass: {passed}{C.END}  |  {C.FAIL}Fail: {failed}{C.END}")
    if failed:
        print(f"\n{C.FAIL} Endpoints com erro:{C.END}")
        for r in t.results:
            if not r['ok']:
                print(f"   ✖ [{r['status']}] {r['label']}")
    print(f"{C.HEADER}{'='*55}{C.END}")
    sys.exit(0 if failed == 0 else 1)


if __name__ == "__main__":
    run_tests()