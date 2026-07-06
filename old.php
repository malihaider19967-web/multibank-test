/*
* Refactor this function into proper OOP.
*
* Requirements:
* - Calculate order totals
* - Digital items: 10% tax, no shipping
* - Physical items: 20% tax + shipping based on weight
* - Support discount codes: 'HALF' = 50% off, 'FLAT10' = $10 off
* - Must be easy to add new discount types later
*/

function process_order(array $items, string $coupon): float {
    $total = 0;

    foreach ($items as $item) {
        $price = $item['price'] * $item['qty'];

        if ($item['type'] === 'digital') {
            $tax = $price * 0.10;
        } else {
            $tax = $price * 0.20;
            $price += $item['weight'] * 0.5;
        }

        $total += $price + $tax;
    }

    if ($coupon === 'HALF') {
        $total *= 0.5;
    } elseif ($coupon === 'FLAT10') {
        $total -= 10;
    }

    return $total;
}