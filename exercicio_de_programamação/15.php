<?php

    class Contact {
        public $name;
        public $email;
        public $phone;

        function __construct($name, $email, $phone) {
            $this->name = $name;
            $this->email = $email;
            $this->phone = $phone;
        }

        public function getName() {
            return $this->name;
        }

        public function getEmail() {
            return $this->email;
        }

        public function getPhone() {
            return $this->phone;
        }

        public function setEmail($email) {
            $this->email = $email;
        }

        public function setPhone($phone) {
            $this->phone = $phone;
        }
    }

$contact1 = new Contact("João", "joão@gmail.com", "123456789");
$contact2 = new Contact("Maria", "maria@gmail.com", "987654321");
echo "Contato 1: " . $contact1->getName() . ", Email: " . $contact1->getEmail() . ", Telefone: " . $contact1->getPhone();
echo "<br>";
echo "Contato 2: " . $contact2->getName() . ", Email: " . $contact2->getEmail() . ", Telefone: " . $contact2->getPhone();
echo "<br>";
$contact1->setEmail("joão2@gmail.com");
$contact1->setPhone("111222333");

