echo "Criando as imagens em Docker..."
docker build -t paulomelloo/projeto-php-backend:1.0 backend/.
docker build -t paulomelloo/projeto-mysql-db:1.0 database/.
echo "Imagens criadas com sucesso!"

echo "Fazendo o push das imagens para o Docker Hub..."
docker push paulomelloo/projeto-php-backend:1.0
docker push paulomelloo/projeto-mysql-db:1.0
echo "Push realizado com sucesso!"

echo "Criando serviço no Cluster Kubernetes..."
kubectl apply -f ./services.yml
echo "Serviço criado com sucesso!"

echo "Iniciando o deploy dos containers..."
kubectl apply -f ./deploy.yml
echo "Deploy executado com sucesso!"

echo "Verificando o status dos pods..."
kubectl get pods
echo "Verificando o status dos serviços..."
kubectl get services
echo "Script concluído!"