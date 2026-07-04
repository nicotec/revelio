git config pull.rebase false
git config --global credential.helper store
git pull

sleep 5

#Docker install
# export DOCKER_CLIENT_TIMEOUT=500
# export COMPOSE_HTTP_TIMEOUT=500
# docker-compose --env-file ./.env.dev build --no-cache --pull
docker-compose --env-file ./.env.dev build --pull
docker-compose --env-file ./.env.dev up -d

#Composer
echo "\033[104mphp composer update\033[m"
docker-compose exec php rm -rf var/cache/*
docker-compose exec php composer update

#BDD setup
# echo "\033[104mphp bin/console app:deploy --client=all\033[m"
# docker-compose exec php php bin/console app:deploy --client=all

#docker-compose exec crema yarn

##JWT
Directory="api/config/jwt"
if [ ! -d "$Directory" ]; then
	echo "\033[104mphp bin/console lexik:jwt:generate-keypair\033[m"
		# shellcheck disable=SC2016
		docker-compose exec php sh -c '
			set -e
			php bin/console lexik:jwt:generate-keypair
			setfacl -R -m u:www-data:rX -m u:"$(whoami)":rwX config/jwt
			setfacl -dR -m u:www-data:rX -m u:"$(whoami)":rwX config/jwt
		'
fi

# echo "\033[104mphp bin/console assets:install --client=demo\033[m"
# docker-compose exec php php bin/console assets:install --client=demo



