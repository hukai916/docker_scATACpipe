# Docker image containing NGINX and MySQL for easy web application hosting
- hukai916/web_base:0.1: contains NGINX and MYSQL


## Reference:
1.  https://medium.com/warp9/deploying-a-static-website-in-a-docker-container-f6b7d8eed15f
2.  How to configure NGINX and MYSQL according to ChatGPT:
  - In this example, we start NGINX and MySQL using the nginx and service mysql start commands. We then wait for MySQL to start by sleeping for 10 seconds. We check if the mydb database exists, and create it if it doesn't using the CREATE DATABASE command. Finally, we keep the container running by using the tail -f /dev/null command, which prevents the container from exiting. You can modify this script to suit your specific requirements.
3.  How to configure NGINX: https://www.nginx.com/blog/setting-up-nginx/
