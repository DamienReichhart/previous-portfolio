FROM httpd:alpine


# Copy the Apache virtual host configuration file to the container
COPY apache/config/apache.vhost.conf /usr/local/apache2/conf/extra/apache.vhost.conf

# Enable Apache modules to ensure proper functionality
RUN sed -i \
    # Uncomment the configuration for mod_deflate to enable compression
     -e '/#LoadModule deflate_module/s/^#//g' \
     # Uncomment the configuration for mod_proxy to enable proxying capabilities
     -e '/#LoadModule proxy_module/s/^#//g' \
     # Uncomment the configuration for mod_proxy_fcgi to enable FastCGI proxy module
     -e '/#LoadModule proxy_fcgi_module/s/^#//g' \
     # Uncomment the configuration for mod_rewrite to enable URL rewriting
     -e '/#LoadModule rewrite_module/s/^#//g' \
     /usr/local/apache2/conf/httpd.conf

# Enable mod_ssl and other required modules
RUN sed -i '/LoadModule ssl_module/s/^#//g' /usr/local/apache2/conf/httpd.conf \
    && sed -i '/LoadModule socache_shmcb_module/s/^#//g' /usr/local/apache2/conf/httpd.conf



COPY ./apache/certs/server.crt /usr/local/apache2/conf/server.crt
COPY ./apache/certs/server.key /usr/local/apache2/conf/server.key

# Include the virtual host configuration file in the main Apache configuration
RUN echo "Include /usr/local/apache2/conf/extra/apache.vhost.conf" >> /usr/local/apache2/conf/httpd.conf

WORKDIR /var/www/html
