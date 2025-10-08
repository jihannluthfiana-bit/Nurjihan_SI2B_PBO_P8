<?php
// Class custom exception
class customException extends Exception {
    public function errorMessage() {
        // Pesan error khusus
        $errorMsg = 'Error pada baris '.$this->getLine().' di file '.$this->getFile().
        ': <b>'.$this->getMessage().'</b> tidak valid sebagai E-Mail address';
        return $errorMsg;
    }
}

// Array berisi data email
$emails = [
    "lab4a@polsub.ac.id",
    "lab4b@polsub.ac.id",
    "lab5a@polsub.ac.id",
    "lab5b@polsub.ac.id",
    "someone@example.com"
];

$valid = 0;
$invalid = 0;

foreach ($emails as $email) {
    try {
        // Validasi format email
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === FALSE) {
            throw new customException($email . " format email tidak valid");
        }

        // Cek apakah email mengandung kata "lab4" atau "lab5"
        if (strpos($email, "lab4") === FALSE && strpos($email, "lab5") === FALSE) {
            throw new Exception("$email tidak mengandung kata 'lab4' atau 'lab5'");
        }

        // Jika lolos semua validasi
        echo "$email mengandung kata 'lab4/lab5' dan E-mail valid<br>";
        $valid++;

    } catch (customException $e) {
        echo $e->errorMessage() . "<br>";
        $invalid++;
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "<br>";
        $invalid++;
    }
}

echo "<br>Terdapat $valid email valid dan $invalid email tidak valid<br>";
?>
