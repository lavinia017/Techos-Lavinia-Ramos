# Modelos de Domínio e Entidades — Sistema TechOS

Este documento detalha o mapeamento das entidades de negócio e atributos principais estruturados para o sistema **TechOS**:

* **Usuario:** `id`, `nome`, `email`, `senha` (hash), `perfil` (`admin` | `tecnico`).
* **Cliente:** `id`, `nome_razao_social`, `cpf_cnpj`, `telefone`, `email`, `endereco`.
* **Equipamento:** `id`, `cliente_id`, `tipo`, `marca`, `modelo`, `numero_serie`, `problema_relatado`.
* **OrdemServico:** `id`, `cliente_id`, `equipamento_id`, `usuario_id`, `descricao_problema`, `laudo_tecnico`, `valor_servico`, `status`, `data_abertura`, `data_fechamento`.
