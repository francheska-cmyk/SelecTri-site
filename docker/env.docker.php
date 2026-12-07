<?php
//Configuration de la BDD dans Docker (valeurs de test, différentes de celles de production)
//DB_HOST = "db" : le nom du conteneur MySQL dans docker-compose.yml
const DB_HOST     = "db";
const DB_PORT     = 3306;
const DB_NAME     = "selectri";
const DB_USER     = "selectri_user";
const DB_PASSWORD = "selectri_docker";
const DB_CHARSET  = "utf8mb4";
