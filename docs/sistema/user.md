# Utilizadores

Gestão de utilizadores no sistema.

---

## Quem tem acesso

| Acção        | Perfis autorizados                              |
|--------------|-------------------------------------------------|
| Ver lista    | super-admin, admin     |
| Ver detalhe  | super-admin, admin, owner        |
| Criar        | super-admin, admin      |
| Editar       | super-admin, admin, owner      |
| Apagar       | super-admin, admin      |
| Restaurar    | super-admin     |

---

## Campos

| Campo | Obrigatório | Tipo | Observações |
|-------|-------------|------|-------------|
| Nome | Sim | Texto | O campo Nome é obrigatório |
| Email | Sim | Texto | O campo Email é obrigatório |
| Password | Sim | Texto | O campo Password é obrigatório |
| Fotografia | Não | Ficheiro | Upload de ficheiro |
| Estado | Sim | Opção | Opções: active, suspended, pending |
| Papel | Não | Referência | Ligado a outra entidade |

---

## Estados e Transições

**Estados possíveis:** active → suspended → pending


---

## Funcionalidades disponíveis

- **Exportação** — a lista pode ser exportada para Excel ou CSV.
- **Ficheiros anexos** — é possível anexar ficheiros (imagens, documentos) ao registo.
- **Auditoria** — todas as alterações ficam registadas com o utilizador responsável e a data/hora.

---

## Relações com outras áreas

- Cada **Utilizador** pertence a um(a) **Role**.

---

## Perguntas frequentes

**Posso apagar um registo utilizador?**
Apenas os perfis com permissão de apagar podem fazê-lo, e a acção fica registada no histórico de auditoria. Registos apagados podem ser restaurados por um administrador.





