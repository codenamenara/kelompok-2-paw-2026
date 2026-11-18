<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <style>
        :root {
    --bgcolor: rgb(255, 254, 228);
    --color1:  rgb(255, 235, 191);
    --accent: rgb(178, 0, 0);
    --accent2: rgb(102, 220, 11);
}

body{
background-color: var(--bgcolor);
display: flex;
align-items: center;
flex-direction: column;
}

#dashboard-header{
    display: flex;
    align-items:center;
    margin-bottom: 40px;
}

.dashboard-title{
    font-family: Arial Narrow, sans-serif;
    font-size: 55px;
    margin: 0;
    color: var(--accent);
}

.rangkuman-container{
    display: flex;
    flex-direction: row;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    margin: 0 auto;
}

.rangkuman-card {
    diplay: flex;
    flex-direction: column;
    align-items: center;
    background-color: var(--color1);
    width: 400px;
    border: 2px solid black;
}

.rangkuman-title{
    color: var(--accent);
    font-family: Arial Narrow, sans-serif;
    padding: 10px;
    font-size: 40px;
}

.rangkuman-content{
    color: var(--accent);
    font-family: Arial Narrow, sans-serif;
    font-size: 30px;
    padding-left: 10px;
}

.stok-menu-btn{
    width: 820px;
    height: 100px;
    background-color:var(--accent2);
    color: var(--bgcolor);
    font-family: Arial Narrow, sans-serif;
    font-size: 30px;
    font-weight: bold;
    border: 2px solid black;
}
    </style>
</head>
<body>
    <header>
        <div id ="dashboard-header">

            <div id="logo">
                <img src="images/logo.png.png" alt="saraslice logo" style="width:auto; height: 100px; margin: 20px;">
            </div>
            <h1 class="dashboard-title">SaraSlice <span style="color:var(--color1); background-color:var(--accent)">Dashboard</span> (˶˃ ᵕ ˂˶)</h1>
        </div>
</header>
    

<main class = "dashboard-content">
    <section class ="rangkuman-container">
        
    <div class = "rangkuman-card">
            <h1 class = "rangkuman-title"> 
                Total Penjualan!!
            </h1>
            <p class = "rangkuman-content">
               Rp {{ number_format($totalPenjualan, 0, ',', '.')}}
            </p>
</div> 

<div class = "rangkuman-card">
            <h1 class = "rangkuman-title"> 
                Peringkat Menu!!
            </h1>
            @foreach ($peringkatMenu as $menu)
            <p class = "rangkuman-content">
                <span style="font-weight: bold"> {{ $menu['nama'] }} </span> ~ {{ $menu['terjual'] }} terjual
            </p>
            @endforeach
</div> 

<button class = "stok-menu-btn">
    Stok Menu
</button>
</section>
</main>
</body>
</html>