#!/bin/bash

proyecto="$1"
mensaje="$2"

if [ -z "$proyecto" ]; then
    echo "Error: Debes indicar el nombre o ruta del proyecto."
    echo "Uso: ./wix.sh nombre_del_proyecto [contenido_index]"
    exit 1
fi

mkdir -p "$proyecto"

echo "$mensaje" | cat > "$proyecto/index.php"

mkdir -p "$proyecto/css/user"
echo "" > "$proyecto/css/user/estilo.css"

mkdir -p "$proyecto/css/admin"
echo "" > "$proyecto/css/admin/estilo.css"

mkdir -p "$proyecto/img/avatars"
mkdir -p "$proyecto/img/buttons"
mkdir -p "$proyecto/img/products"
mkdir -p "$proyecto/img/pets"

mkdir -p "$proyecto/js/validations"
echo "" > "$proyecto/js/validations/login.js"
echo "" > "$proyecto/js/validations/register.js"

mkdir -p "$proyecto/js/effects"
echo "" > "$proyecto/js/effects/panels.js"

mkdir -p "$proyecto/tpl"
echo "" > "$proyecto/tpl/main.tpl"
echo "" > "$proyecto/tpl/login.tpl"
echo "" > "$proyecto/tpl/register.tpl"
echo "" > "$proyecto/tpl/panel.tpl"
echo "" > "$proyecto/tpl/profile.tpl"
echo "" > "$proyecto/tpl/crud.tpl"

mkdir -p "$proyecto/php"
echo "" > "$proyecto/php/create.php"
echo "" > "$proyecto/php/read.php"
echo "" > "$proyecto/php/update.php"
echo "" > "$proyecto/php/delete.php"
echo "" > "$proyecto/php/dbconect.php"

echo "trabajo terminado con exito!"
