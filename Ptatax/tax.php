<?php
// 1. Variables Define Karna
$phoneModel = "Samsung Galaxy S23"; // Phone ka naam (String)
$basePrice = 250000;                // Phone ki qeemat (Integer)
$isImported = true;                 // Kya phone bahar se aaya hai? (Boolean: true ya false)

// 2. PTA Tax Logic (If...Else)
if ($isImported) {
    // Agar imported hai toh 20% PTA Tax lagega
    $taxAmount = $basePrice * 0.20; 
    $finalPrice = $basePrice + $taxAmount;
} else {
    // Agar imported nahi hai toh tax 0 hoga
    $finalPrice = $basePrice;
}

// 3. Output Display (HTML Tags ke saath)
echo "<h1>The final price for the $phoneModel  Rs. $finalPrice</h1>";
?>