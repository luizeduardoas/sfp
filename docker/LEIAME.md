# Ambiente de desenvolvimento do SFP (Docker no lueli-server)

| Servico | Funcao | Porta |
|---|---|---|
| `web` | Apache + PHP 8.3 com o codigo do repositorio (`~/sfp`) | 8085 |
| `db` | MySQL 8.0.46, base `sfp` (DBeaver: usuario `sfp`) | 3310 |
| `mailpit` | Caixa de e-mail falsa | 8028 |

## Primeira instalacao (no lueli-server)
```bash
cd ~ && git clone -b feat/2026-12-17-ambiente-docker https://github.com/luizeduardoas/sfp.git sfp
cd ~/sfp/docker
cp .env.exemplo .env && nano .env
sudo docker compose up -d --build
# imagens padrao de uploads
sudo docker compose exec web sh -c 'cp -rn /var/www/html/uploads/. /var/www/dados/uploads/ && chown -R www-data:www-data /var/www/dados'
```

## Carregar o banco (copia da homologacao)
Gere o dump no VPS com `--routines --triggers --no-tablespaces --set-gtid-purged=OFF`, copie para `~` e rode:
```bash
cd ~/sfp/docker
zcat ~/sfp_homolog.sql.gz | sed -E 's/DEFINER=`[^`]+`@`[^`]+`/DEFINER=`sfp`@`%`/g' \
  | sudo docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" --default-character-set=utf8mb4 sfp'
rm ~/sfp_homolog.sql.gz
```

## Dia a dia
```bash
cd ~/sfp/docker
sudo docker compose up -d        # ligar
sudo docker compose down         # desligar (mantem os dados)
sudo docker compose logs -f web  # ver erros
```

## Codigo
O codigo e editado em `D:\Git\sfp`. O NetBeans envia por SFTP para `~/sfp` ao salvar
(Run As: Remote Web Site; host `lueli-server`; Initial Directory `/home/luizeduardoas/sfp`;
Project URL `http://lueli-server:8085/`). Nunca editar arquivos direto no servidor.
A fonte oficial e o Git local.
