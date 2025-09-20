<?php

class Product{
    // properties
    public string $name;
    public int $price;
    public string $brand;
    public string $image;
    public string $description;
    public int $tax;
    
    function __construct($name,$price,$brand,$image,$description,$tax)
    {
        $this->name=$name;
        $this->price=$price;
        $this->brand=$brand;
        $this->image=$image;
        $this->description=$description;
        $this->tax=$tax;
    }
    function getName(){
        return "welcome $this->name";
    }
    
    function priceAfterDiscount($discount){
        return $this->price-($this->price * ($discount/100)) ;
    }
    
    function getFinalPrice($discount=0){
        $priceAfterDiscount=$this->priceAfterDiscount($discount);
        return $priceAfterDiscount +($priceAfterDiscount*($this->tax/100));
        
    }
}


$pro1=new Product("iphone 12 pro",10000,"apple","img/download_1_43b73bf4-b526-443c-bae7-26469a2bcfb0.webp","this is my phone",6);

$pro2=new Product("iphone 13 pro",20000,"apple","img/61HKXQGjscL.__AC_SX300_SY300_QL70_ML2_.jpg","this is my phone",6);

$pro3=new Product("iphone 16 pro",30000,"apple","img/download_3_92294658-5183-4d84-9e9d-5ab069b695ab.webp","this is my phone",6);


?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
</head>

<body>
    <h1 class="text-center alert alert-success" style="width: 80%;margin:auto"> All Product</h1>


    <table class=" table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>price</th>
                <th>Image</th>
                <th>Brand</th>
                <th>Description</th>
                <th>tax</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $products=[$pro1,$pro2,$pro3];
                foreach($products as $product):
            ?>
            <tr>
                <td><?=$product->name?></td>
                <td><?=$product->price?></td>
                <td><img src="<?=$product->image?>" style="width:150px;height:150px"></td>
                <td><?=$product->brand?></td>
                <td><?=$product->description?></td>
                <td><?=$product->tax?></td>
            </tr>
            <?php endforeach ;?>
        </tbody>
    </table>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

</body>

</html>
</body>

</html>