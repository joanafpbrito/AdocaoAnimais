
------------------------------------------------
# AdoptDontShop 

Academic project built with Laravel, Blade and MySql

# You will need:

0. Visual Studio Code -> https://code.visualstudio.com/download
1. PHP 8.5 -> https://php.new/install/windows/8.5
2. Composer -> https://getcomposer.org
3. XAMPP -> https://www.apachefriends.org/pt_br/download.html
4. Git -> https://www.github.com
Laravel documentation -> https://laravel.com/docs

Verificar instalacao:
php -v
composer -V
laravel -v
git --version

# Run the Project

git clone https://github.com/joanafpbrito/AdocaoAnimais.git
cd AdocaoAnimais

composer install

copy .env.example .env (Windows CMD) or Copy-Item .env.example .env (powershell)

php artisan key:generate

# Database

  --> New Database:

PhpMyAdmin
Start MySql in XAMPP
Open phpMyAdmin
CREATE DATABASE adocaoanimais CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

Open .env
DB_CONNECTION=mysql
DB_HOST=<server>
DB_PORT=3306
DB_DATABASE=<db name>
DB_USERNAME=<user>
DB_PASSWORD=<password>

php artisan migrate: --seed  --> for empty database

php artisan db:seed  --> run all seeders again

php artisan db:seed --class=ShelterSeeder  --> seed only shelters table

php artisan db:seed --class=AnimalSeeder  --> seed only animals table

php artisan migrate:fresh --seed  --> deletes all existing tables and data and creates again

IMPORTANT:
Never run migrate:fresh on a database containing data you want to preserve.


  --> Already Existing Database:

php artisan db:show

php artisan migrate:status -> see what ran before

php artisan migrate  -> migrate pendencies


Database Structure:
- 'shelters' (1): id(auto-increment), name, address, zip_code, city, phone, email
- 'animals' (N): id(auto-increment), name, species, race, gender, age_months, entry_date, description, adopted, shelter_id(FK shelter)

php artisan serve

Open in browser

# Routes
'/'                                    'welcome'
'/animals'                             'animals.index'
'/animals/{animal}'                    'animals.show'
'/shelters'                            'shelters.index'
'/shelters/{shelter}'                  'shelters.show'
fallback                               'errors.404'
