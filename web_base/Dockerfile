FROM ubuntu:lunar

# Install NGINX and MySQL
RUN apt-get update && \
    apt-get install -y nginx mysql-server

# Copy the NGINX configuration file
COPY nginx.conf /etc/nginx/nginx.conf

# Copy the script to start the services
COPY start.sh /start.sh

# Make the script executable
RUN chmod +x /start.sh

# Expose the necessary ports
EXPOSE 80

# Copy indexl.html
COPY index.html /var/www/html/

# Start NGINX and MySQL using the start script
CMD ["/start.sh"]
