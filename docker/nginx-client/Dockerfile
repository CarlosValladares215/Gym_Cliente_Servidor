FROM nginx:1.25-alpine

COPY docker/nginx-client/default.conf /etc/nginx/conf.d/default.conf
COPY public/assets /var/www/html/public/assets

EXPOSE 80
