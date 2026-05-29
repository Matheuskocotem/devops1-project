#!/bin/bash
set -e

DOMAIN="taskflow.test"
DIR="$(cd "$(dirname "$0")" && pwd)"

echo "==> Gerando CA raiz (TaskFlow Root CA)..."
openssl genrsa -out "$DIR/ca.key" 4096 2>/dev/null
openssl req -x509 -new -nodes -key "$DIR/ca.key" -sha256 -days 3650 \
    -out "$DIR/ca.crt" \
    -subj "/C=BR/ST=Parana/L=Curitiba/O=TaskFlow/CN=TaskFlow Root CA"

echo "==> Gerando chave do servidor..."
openssl genrsa -out "$DIR/taskflow.key" 2048 2>/dev/null

echo "==> Gerando CSR..."
openssl req -new -key "$DIR/taskflow.key" \
    -out "$DIR/taskflow.csr" \
    -subj "/C=BR/ST=Parana/L=Curitiba/O=TaskFlow/CN=$DOMAIN"

cat > "$DIR/taskflow.ext" <<EOF
authorityKeyIdentifier=keyid,issuer
basicConstraints=CA:FALSE
keyUsage = digitalSignature, nonRepudiation, keyEncipherment, dataEncipherment
subjectAltName = @alt_names

[alt_names]
DNS.1 = $DOMAIN
DNS.2 = www.$DOMAIN
EOF

echo "==> Assinando certificado com a CA..."
openssl x509 -req \
    -in "$DIR/taskflow.csr" \
    -CA "$DIR/ca.crt" \
    -CAkey "$DIR/ca.key" \
    -CAcreateserial \
    -out "$DIR/taskflow.crt" \
    -days 825 -sha256 \
    -extfile "$DIR/taskflow.ext"

rm -f "$DIR/taskflow.csr" "$DIR/taskflow.ext"

echo ""
echo "✓ Certificados gerados em $DIR/"
echo "  ca.crt       — CA raiz (instale no navegador)"
echo "  taskflow.crt — certificado do servidor"
echo "  taskflow.key — chave privada"
echo ""
echo "Para adicionar o domínio localmente:"
echo "  echo '127.0.0.1 taskflow.test' | sudo tee -a /etc/hosts"
