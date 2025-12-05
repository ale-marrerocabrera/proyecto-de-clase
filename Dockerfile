FROM php:8.2-apache


RUN apt-get update && apt-get install -y curl gnupg \
    && curl -fsSL https://deb.nodesource.com/setup_18.x | bash - \
    && apt-get install -y nodejs

COPY /src /var/www/html/

RUN npm install sass    

WORKDIR /var/www/html

EXPOSE 80
