<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Traits\FormatsEtb;
use Illuminate\Http\Request;


class AreasController extends Controller
{
    use FormatsEtb;
    public function index(Request $request)
    {
        return response()->json(['Bole', 'Kazanchis', 'piassa', 'megenagna']);
    }

    function formatEtb(int $santim): string
{
    return number_format($santim / 100, 2) . ' ETB';
}

Public function text(){
    $menu = [
    ['name' => 'Doro Wat', 'price' => 42000],
    ['name' => 'Shiro',    'price' => 18000],
      ['name' => 'Beyaynet', 'price' => 22000],
    ['name' => 'tibs',    'price' => 30000],
];

// Arrow function: one expression, auto-captures scope
 $names = array_map(fn ($d) => $d['name'], $menu);
 
$min  = $budget =20000;
$max = 30000;
 $cheap   = array_filter($menu, fn ($d) => $d['price'] >= $min && $d['price']<=$max);

// Closure: a block, and capture is explicit with use
// $withFee = function (array $d) use ($budget): array {
//     $d['affordable'] = $d['price'] <= $budget;
//     return $d;
// };

// use (&$x) captures by reference — the outer value changes
$count = 0;
 $tally = function () use (&$count) { $count++; };
echo $count;
 $this -> formatEtb(10);
 return $this->toEtb($min);
$s = OrderStatus::from('placed');
echo $s->value;    // placed
echo $s->label();  // Placed
}


};



