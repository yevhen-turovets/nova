## Laravel Backend installation

To install a project, run the following commands:

```
cp .env.example .env
```

Remember to change database table and user configuration in .env file

```
php artisan key:generate
composer install
npm install
```

To create the database use command:

```
php artisan migrate
```

### (Not for production) If you want to create the database with fake data, run this command instead of previous:
```
php artisan migrate:fresh --seed
```

Fill the database with the necessary initial data for production:

```
php artisan db:seed --class=ProdDatabaseSeeder
```

### Get API KEYS
Go to the service https://vatsense.com/. This service is used for receiving country taxes. You need to create an account and an API KEY. Copy API KEY and paste it to VATSENSE_API_KEY variable in env file. 

Go to ably websocket service https://ably.com/. This service is used for sending messages in realtime using websockets.  The free plan has some limitations on sending messages. You can see the pricing plans at https://ably.com/pricing. You need to create an account and an API KEY. Copy API KEY and paste it to ABLY_KEY variable in env file. 


Get ICENOX API KEY from mail. Copy API KEY and paste it to ICENOX_API_KEY variable in env file. 

To fill country taxes into the database run:
```
php artisan countries:update-tax-rates
```

After the database is installed following this commands:

```
php artisan optimize:clear
php artisan storage:link

```
Change the permissions of a storage directory:
```
chmod -R  775 storage
```
Go to nginx config file on server (replace config-file to name of your nginx config file name):
```
cd /etc/nginx/conf.d
nano config-file
```
Change root in nginx config file to public folder path (replace path_to_project):
```
root /usr/share/nginx/path_to_project/public;
index index.html index.htm index.php;
```

### Supervisor process manager setup for queue management
Supervisor is a process monitor for the Linux operating system, and will automatically restart your queue:work processes if they fail.
Supervisor process monitor can detect when your queue:work processes exit and automatically restart them. In addition, process monitors can allow you to specify how many queue:work processes you would like to run concurrently. Supervisor is a process monitor commonly used in Linux environments.
Documentation of Supervisor: https://laravel.com/docs/11.x/queues#installing-supervisor

To install Supervisor on Ubuntu, you may use the following command:
```
sudo apt-get install supervisor
```
Supervisor configuration files are typically stored in the /etc/supervisor/conf.d directory. Within this directory, you may create any number of configuration files that instruct supervisor how your processes should be monitored. 
You need to go to the folder with Supervisor configuration files and create a new configuration file:
```
cd /etc/supervisor/conf.d
sudo touch /etc/supervisor/conf.d/laravel-worker.conf
```
Paste this into the config file. Replace the example Laravel project path with yours.
Example of supervisor configuration file:
```
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php  /var/www/demo-project/artisan queue:work --sleep=3 --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=root
numprocs=8
redirect_stderr=true
stdout_logfile=/var/www/demo-project/storage/logs/worker.log
stopwaitsecs=3600
```
Once the configuration file has been created, you may update the Supervisor configuration and start the processes using the following commands:
```
sudo supervisorctl reread
 
sudo supervisorctl update
 
sudo supervisorctl start "laravel-worker:*"
```
To get all process status info run command:
```
sudo supervisorctl status
```
Now you are able to log in to Admin panel with following credentials:

```
EMAIL: test@example.com
PASSWORD: password
```
You are able to log in to Seller panel with following credentials:

```
EMAIL: seller@example.com
PASSWORD: password
```
## Frontend installation

Go to frontapps/demosuite-order2 folder from root:
```
cd frontapps/demosuite-order2
```
Install dependecies:
```
npm install
```
Copy env.example to .env:
```
cp .env.example .env
```
Set those variables to env. Paste your backend APP_URL.
```
VITE_API_BASE_URL=APP_URL/api
VITE_STORAGE_BASE_URL=APP_URL/storage
VITE_ABLY_PUBLIC_KEY=
```
Create optimized files for production
```
npm run build
```
Go to nginx conf file on server (replace config-file to name of your nginx config file name):
```
cd /etc/nginx/conf.d
nano config-file
```
Change root in nginx conf to frontend build folder (replace path_to_project):
```
root /path_to_project/frontapps/demosuite-order2/dist;
```

Change location path in nginx conf to:
```
location / {
                try_files $uri $uri/ /index.html;
        }
```



