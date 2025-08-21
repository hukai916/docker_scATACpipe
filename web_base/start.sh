#!/bin/sh

# Start MySQL
# service mysql start
#
# # Wait for MySQL to start
# sleep 10

# Start NGINX
nginx -g "daemon off;" # simply "nginx" won't work

# # Check if the database exists, and create it if it doesn't
# if [ "$(mysql -s -N -e "SELECT COUNT(*) FROM information_schema.schemata WHERE schema_name='mydb'")" = 0 ]; then
#     mysql -e "CREATE DATABASE mydb"
# fi

# Keep the container running
tail -f /dev/null # seems not needed, place it here to follow convention
