### Installation from scratch

```sh
git clone https://github.com/fschutt/maps4print-website.git

sudo apt install apache2 libapache2-mod-php7.2 php7.2 php7.2-mysql mysql-server \
                 php-mbstring php-xml php7.2-zip composer php-gettext php-curl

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
sudo mysql -u root -p
CREATE DATABASE testm4p;
-- warning: do this BEFORE selecting the database!
CREATE USER IF NOT EXISTS 'felix'@'localhost' IDENTIFIED WITH sha256_password BY 'password2' REQUIRE SSL;
use testmp4;
REVOKE ALL PRIVILEGES ON *.* FROM 'felix'@'localhost';
FLUSH PRIVILEGES;
GRANT SELECT, INSERT, UPDATE, DELETE on testm4p.* to 'felix'@'localhost' IDENTIFIED BY 'password2';
FLUSH PRIVILEGES;
quit
# To delete: DROP USER IF EXISTS 'felix'@'localhost';
```
### Configuring SSL (optional)

Without SSL you can't connect to the database (as a regular user). 

```sh
cd /etc/mysql/

openssl genrsa 2048 > ca-key.pem
openssl req -new -x509 -nodes -days 1095 -key ca-key.pem > ca-cert.pem

# Country Name (2 letter code) [AU]:DE
# State or Province Name (full name) [Some-State]:Deutschland
# Locality Name (eg, city) []:Salmünster
# Organization Name (eg, company) [Internet Widgits Pty Ltd]:Maps4Print Einzelunternehmung
# Organizational Unit Name (eg, section) []:
# Common Name (e.g. server FQDN or YOUR name) []:maps4print.com
# Email Address []:support@maps4print.com

openssl req -newkey rsa:2048 -days 1095 -nodes -keyout server-key-pkcs8.pem > server-req.pem

# Country Name (2 letter code) [AU]:DE
# State or Province Name (full name) [Some-State]:Deutschland
# Locality Name (eg, city) []:Salmünster
# Organization Name (eg, company) [Internet Widgits Pty Ltd]:Maps4Print Einzelunternehmung
# Organizational Unit Name (eg, section) []:
# Common Name (e.g. server FQDN or YOUR name) []:maps4print.com
# Email Address []:support@maps4print.com
#
# Please enter the following 'extra' attributes
# to be sent with your certificate request
# A challenge password []: password3
# An optional company name []:Maps4Print

openssl rsa -in server-key-pkcs8.pem -out server-key.pem
openssl x509 -req -in server-req.pem -days 1095 -CA ca-cert.pem -CAkey ca-key.pem -set_serial 01 > server-cert.pem

openssl req -newkey rsa:2048 -days 1095 -nodes -keyout client-key-pkcs8.pem > client-req.pem

# Country Name (2 letter code) [AU]:DE
# State or Province Name (full name) [Some-State]:Deutschland
# Locality Name (eg, city) []:Salmünster
# Organization Name (eg, company) [Internet Widgits Pty Ltd]:Maps4Print Einzelunternehmung
# Organizational Unit Name (eg, section) []:
# Common Name (e.g. server FQDN or YOUR name) []:maps4print.com
# Email Address []:support@maps4print.com
#
# Please enter the following 'extra' attributes
# to be sent with your certificate request
# A challenge password []: password4
# An optional company name []:Maps4Print

openssl rsa -in client-key-pkcs8.pem -out client-key.pem
openssl x509 -req -in client-req.pem -days 1095 -CA ca-cert.pem -CAkey ca-key.pem -set_serial 01 > client-cert.pem

chmod 400 /etc/mysql/*.pem
chown mysql /etc/mysql/*.pem
```
Then, edit `/etc/mysql/mysql.cnf` to have SSL enabled:

```sh
sudo nano /etc/mysql/mysql.cnf

# add to the end:
[mysqld]
ssl=1
ssl-ca=/etc/mysql/ca-cert.pem
ssl-cert=/etc/mysql/server-cert.pem
ssl-key=/etc/mysql/server-key.pem

[client]
ssl-ca=/etc/mysql/ca-cert.pem
ssl-cert=/etc/mysql/client-cert.pem
ssl-key=/etc/mysql/client-key.pem
```
.. and do a `sudo service mysql restart`.

### Setting up the PHP code / populating the database

Then run this from inside the /website folder:

```sh
composer install
# composer update --no-scripts # only for updating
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

Edit the `APP_URL` of the `/website/config/app.php`:

```php
    'url' => env('APP_URL', 'http://laravel.dev'), // change this to the correct URL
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

**WARNING: You need to adjust the path in this config from "/home/ubuntu/..." to "/var/var-www/..."!**

```xml
<VirtualHost *:80>
    ServerName www.laravel-dev.local
    ServerAlias laravel-dev.local
    ServerAdmin webmaster@localhost
    DocumentRoot /home/ubuntu/Development/maps4print-website/website/public
    LogLevel debug
    ErrorLog ${APACHE_LOG_DIR}/error.log
    SetEnv APPLICATION_ENV "development"
    <Directory /home/ubuntu/Development/maps4print-website/website >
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
