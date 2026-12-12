
------------------------------------------------
# AdoptDontShop 

Academic project built with Laravel, Blade and MySql

# You will need:

0. Visual Studio Code -> https://code.visualstudio.com/download
1. PHP 8.5 -> https://php.new/install/windows/8.5
2. Node.js ->  https://nodejs.org
3. Composer -> https://getcomposer.org
4. XAMPP -> https://www.apachefriends.org/pt_br/download.html
5. Git -> https://www.github.com
6. Laravel -> https://laravel.com/php/docs/installation

Verificar instalacao:
php -v
composer -V
laravel -v
node -v
npm -v

# Run the Project

git clone https://github.com/joanafpbrito/AdocaoAnimais.git
cd adocaoanimais

composer install

copy .env.example .env
php artisan key:generate

Open .env
DB_CONNECTION=mysql
DB_HOST=<server>
DB_PORT=3306
DB_DATABASE=<db name>
DB_USERNAME=<user>>
DB_PASSWORD=<password>

# Database

  --> New Database:

PhpMyAdmin
CREATE DATABASE adocaoanimais CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

php artisan db:seed -> seed all database *Do not run php artisan db:seed in database that already has data, it will duplicate.
php artisan migrate:fresh --seed -> delete all and seed again

  --> Already Existing Database:

php artisan db:show

php artisan migrate:status -> see what ran before
php artisan migrate  -> migrate pendencies
php artisan db:seed --class=ShelterSeeder -> seed only shelters table
php artisan db:seed --class=AnimalsSeeder -> seed only animals table

IMPORTANT:
You cannot fresh seed this project. Seeders are not compatible with posterior migrations and changes! see migration \AdocaoAnimais\database\migrations\2026_12_11_193927_rename_age_to_age_months_in_animals_table.php

Database Structure:
- 'shelters' (1): id(auto-increment), name, address, zip_code, city, phone, email
- 'animals' (N): id(auto-increment), name, species, race, gender, age_months, entry_date, description, adopted, shelter_id(FK shelter)

php artisan serve

# Roots
'/'                                    'welcome'
'/animals'                             'animals.index'
'/animals/{animal}'                    'animals.show'
'/shelters'                            'shelters.index'
'/shelters/{shelter}'                  'shelters.show'
fallback                               'errors.404'
