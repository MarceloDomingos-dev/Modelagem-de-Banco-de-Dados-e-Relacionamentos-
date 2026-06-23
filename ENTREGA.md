# Resposta

A chave estrangeira deve ficar na tabela **`albums`**, no campo **`artista_id`**.

A justificativa é que a tabela `albums` representa o lado **muitos** do relacionamento: um artista pode possuir vários álbuns, mas cada álbum pertence a apenas um artista. Dessa forma, cada álbum armazena o identificador do artista ao qual está vinculado, evitando a repetição dos dados do artista.
