ORIGINAL
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/www/LMSpayment/public"
    ServerName lmspay.test
    <Directory "C:/xampp/htdocs/www/LMSpayment/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>

# Añade esto a xampp/apache/conf/extra/httpd-vhosts.conf
# Ajusta DocumentRoot a la ruta real de tu carpeta /public dentro de LMSpayment.

# Redirige HTTP -> HTTPS para que nunca se cargue el checkout en un contexto inseguro
# ----------------------------------------------------------------------
# 1. LMS Payment (HTTP -> HTTPS Redirect)
# ----------------------------------------------------------------------
<VirtualHost *:80>
    ServerName lmspay.test
    Redirect permanent / https://lmspay.test/
</VirtualHost>

# ----------------------------------------------------------------------
# 2. LMS Payment (HTTPS)
# ----------------------------------------------------------------------
<VirtualHost *:443>
    ServerName lmspay.test
    DocumentRoot "C:/xampp/htdocs/www/LMSpayment/public"

    SSLEngine on
    SSLCertificateFile "C:/xampp/apache/conf/ssl/lmspay.test.pem"
    SSLCertificateKeyFile "C:/xampp/apache/conf/ssl/lmspay.test-key.pem"

    <Directory "C:/xampp/htdocs/www/LMSpayment/public">
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog "logs/lmspay-error.log"
    CustomLog "logs/lmspay-access.log" common
</VirtualHost>

Corre esto en PowerShell, en la carpeta C:\xampp\apache\conf\ssl:

powershell
$env:OPENSSL_CONF = "C:\xampp\apache\conf\openssl.cnf"
Test-Path $env:OPENSSL_CONF

## Ngrok - Tener cuenta
winget install ngrok.ngrok --force
ngrok update

Si utilizas Laragon o configuraste VirtualHosts en Apache, ejecuta:
  ngrok config add-authtoken 3InIELPpJtqyvKlV7GueeGbB3Ti_3RCbX3ymyjXm7JPZECLvT
  ngrok http --host-header=lmspay.test 80

Opción 2: Si entras por la carpeta de XAMPP (localhost/LMSpayment)
    ngrok http 80
(Recuerda dejar esa ventana de la terminal abierta mientras haces las pruebas de pago; si la cierras, el túnel de Ngrok se desconectará).

# o apuntando al host local
ngrok http lmspay.test:80

La URL pública que debes usar https://aptitude-glacial-observer.ngrok-free.dev
curl -X POST https://aptitude-glacial-observer.ngrok-free.dev/api/webhooks/wompi

Abre tu navegador e ingresa a [http://127.0.0.1:4040]
ngrok http https://lmspay.test:443 --host-header=lmspay.test