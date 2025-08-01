<?php

 // Inclui o arquivo com a definição da classe Car
 include_once 'models/car.php';

 // Classe responsável por acessar os dados dos carros no banco
 class CarDAO implements CarDAOInterface {

    // Propriedade para armazenar a conexão com o banco de dados
    private $conn;

    // Construtor recebe a conexão PDO e armazena na propriedade $conn
    public function __construct(PDO $conn) {
        $this->conn = $conn;
    }

    // Método para buscar todos os carros (ainda não implementado)
    public function findAll() {

        $cars = [];

        $stmt = $this->conn->query("SELECT * FROM cars");

        $data = $stmt->fetchAll();

        foreach ($data as $item) {
            $car = new Car();

            $car->setid($item['id']);
            $car->setBrand($item['brand']);
            $car->setKm($item['km']);
            $car->setColor($item['color']);

            $cars[] = $car;
        }

        return $cars;
    }

    // Método para criar um novo carro no banco de dados
    public function create(Car $car) {
        // Prepara a query de inserção
        $stmt = $this->conn->prepare("INSERT INTO cars (brand, km, color) VALUES (:brand, :km, :color)");

        // Faz o bind dos valores recebidos do objeto Car
        $stmt->bindValue(':brand', $car->getBrand());
        $stmt->bindValue(':km', $car->getKm());
        $stmt->bindValue(':color', $car->getColor());

        // Executa a query
        $stmt->execute();
    }
 }