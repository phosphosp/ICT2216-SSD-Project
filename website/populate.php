<?php
require 'vendor/autoload.php';

use Faker\Factory;
use Alimama\Models\DB;

// setup Faker and DB connection
$faker = Factory::create('en_US');
$mysqli = DB::getConnection();

// ensure providers for names and text are loaded
$faker->addProvider(new \Faker\Provider\en_US\Person($faker));
$faker->addProvider(new \Faker\Provider\en_US\Company($faker));
$faker->addProvider(new \Faker\Provider\en_US\Text($faker));

// get existing usernames to avoid conflicts
$existingUsers = [];
$result = $mysqli->query("SELECT user_name, email FROM user_table");
while ($row = $result->fetch_assoc()) {
    $existingUsers[] = $row['user_name'];
}

// create 50 new users if they don't already exist
$newUserIds = [];
$createdUsers = 0;

while ($createdUsers < 50) {
    $firstName = $faker->firstName;
    $lastName = $faker->lastName;
    $username = strtolower($firstName . '.' . $lastName);
    $email = strtolower($firstName . '.' . $lastName . '@' . $faker->freeEmailDomain);

    if (in_array($username, $existingUsers)) {
        continue; // skip duplicate
    }

    $password = password_hash("password", PASSWORD_DEFAULT);
    $contact = $faker->numberBetween(80000000, 99999999);
    $stripe_id = '';
    $stmt = $mysqli->prepare("INSERT INTO user_table (stripe_id, user_name, password, email, contact_number) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $stripe_id, $username, $password, $email, $contact);
    $stmt->execute();
    $newUserIds[] = $stmt->insert_id;
    $stmt->close();

    $existingUsers[] = $username; // update to prevent duplicates
    $createdUsers++;
}

// assign each new user a product
foreach ($newUserIds as $user_id) {
    $adjective = $faker->randomElement(['Cuddly', 'Whimsical', 'Sparkling', 'Charming', 'Vibrant', 'Squishy', 'Miniature', 
    'Enchanted', 'Collectible', 'Interactive', 'Snuggly', 'Fuzzy','Dreamy', 'Pint-sized', 'Lovable', 'Playful']);
    $material = $faker->randomElement(['Plush', 'Soft-touch', 'Felted', 'Embroidered', 'Stuffed', 'Cotton','Velvet', 'Woolen', 
    'Knitted', 'Fluffy', 'Silky', 'Shimmering']);
    $productType = $faker->randomElement(['Plushie', 'Stuffed Animal', 'Mascot', 'Cushion', 'Buddy', 
    'Companion','Doll', 'Critter', 'Squish Toy', 'Pillow Pal', 'Character Plush']);

    $productName = "$adjective $material $productType";
    $productDesc = $faker->sentences(3, true);
    $price = $faker->randomFloat(2, 5, 500);
    $inventory = $faker->numberBetween(1, 100);

    $stmt = $mysqli->prepare("INSERT INTO product_table (user_id, product_name, product_description, product_price, product_inventory) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issdi", $user_id, $productName, $productDesc, $price, $inventory);
    $stmt->execute();
    $stmt->close();
}

echo "Seeder finished.\n";