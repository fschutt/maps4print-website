### Installation from scratch

```sh
git clone https://github.com/fschutt/maps4print-website.git

sudo apt install apache2 libapache2-mod-php7.0 php7.0 php7.0-mysql mysql-server \
                 php-mbstring php-xml php7.0-zip composer php-gettext

sudo phpenmod mcrypt
sudo phpenmod mbstring

sudo service mysql start
sudo service apache2 start
```
### Install phpmyadmin (optional)

```sh
# optional
sudo apt install phpmyadmin

# If apache2 asks which system to install (lighthttpd or apache2), you have to use
# the SPACE BAR to select it, then press tab and enter. Then restart apache and you should
# be able to access `localhost/phpmyadmin`. If it happened that you missed it, do this:

sudo ln -s /etc/phpmyadmin/apache.conf /etc/apache2/conf-available/phpmyadmin.conf
sudo a2enconf phpmyadmin.conf
sudo service apache2 reload
```

After the system tools are installed, make a new, empty database (and possibly a user).
If phpmyadmin is installed, open http://localhost/phpmyadmin . If it isn't, connect directly to mysql:

```sql
mysql -u root -p
CREATE DATABASE testm4p;
CREATE USER IF NOT EXISTS 'felix'@'localhost' IDENTIFIED WITH sha256_password BY 'password2' REQUIRE X509;
REVOKE ALL PRIVILEGES ON *.* FROM 'felix'@'localhost';
FLUSH PRIVILEGES;
GRANT SELECT, INSERT, DELETE on testm4p.* to 'felix' IDENTIFIED BY 'password2';
FLUSH PRIVILEGES;
quit
```
# Configuring SSL

Without SSL you can't connect to the database (as a regular user). 
First, edit `/etc/mysql/mysql.cnf` to have SSL enabled:

```sh
sudo nano /etc/mysql/mysql.cnf

ssl=1
ssl-ca=/etc/mysql/ca-cert.pem
ssl-cert=/etc/mysql/server-cert.pem
ssl-key=/etc/mysql/server-key.pem
```

Then run this from inside the /website folder:

```sh
composer update --no-scripts
cp ./.env.example ./env
php artisan key:generate
```

Edit `.env` file for the credentials to the database and change the database fields

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=DATABASENAME
DB_USERNAME=USERNAME
DB_PASSWORD=PASSWORD
```

Then populate the the database

```sh
php artisan migrate:refresh --seed
```

Now the last step is to create a virtualenv so that apache knows where to look for the project.
(see: http://laravel-recipes.com/recipes/25/creating-an-apache-virtualhost)

```sh
sudo nano /etc/apache2/sites-available/m4p.conf
```

```xml
Listen 80
<VirtualHost *:80>
    ServerName www.laravel-dev.local
    ServerAlias laravel-dev.local
    ServerAdmin webmaster@localhost
    DocumentRoot /home/felix/Development/maps4print-website/website/public
    LogLevel debug
    ErrorLog ${APACHE_LOG_DIR}/error.log
    SetEnv APPLICATION_ENV "development"
    <Directory /home/felix/Development/maps4print-website/website >
        Options Indexes MultiViews FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

```sh
sudo a2enmod vhost_alias
sudo a2enmod rewrite
sudo a2enmod negotiation
sudo a2dissite 000-default.conf

cd /etc/apache2/sites-enabled
sudo ln -s ../sites-available/m4p.conf
```

Then restart apache. The last thing is to enter `laravel-dev.local` into the `/etc/hosts` file.

```sh
sudo -- sh -c "printf \"\n127.0.0.1\tlaravel-dev.local\n\" >> /etc/hosts"
```

Now the website will be up and running at `http://laravel-dev.local`, but the css files are not yet
generated - there are only .scss files in the repo.

Install ruby + sass:

```sh
sudo apt install rubygems ruby-dev && sudo gem install sass --no-user-install
sass --watch ./website/public/css
```

That's it.
