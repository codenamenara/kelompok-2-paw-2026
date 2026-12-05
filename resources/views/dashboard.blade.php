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
    --colo2: rgb(255,174,0);
    --accent: rgb(178, 0, 0);
    --accent2: rgb(102, 220, 11);
    --accent3: rgb(41,37,31)
}

*b{
    box-sizing: border-box;
}
body{
background-color: var(--bgcolor);
margin: 0;
padding: 10px 10px;
display: flex;
align-items: center;
flex-direction: column;
}

#dashboard-header{
    display: flex;
    align-items:center;
    justify-content: center;
    margin-bottom: 20px;
    gap: 15px
}

#logo img{
    height:80px;
    width:auto;
}

.dashboard-title{
    font-family:Arial, Helvetica, sans-serif;
    font-size: 55px;
    margin: 0;
    color: var(--accent);
    text-shadow: 2px 2px 1px black;
}

.rangkuman-container{
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}

.rangkuman-card {
    display: flex;
    flex-direction: column;
    background-color: var(--color1);
    padding: 20px;
    min-height: 230px;
    width: auto;
    border-radius: 25px;
    border: 1px solid #F0E3D1;
    box-shadow: 0 5px 15px rgba(70, 30, 0, 0.12);

}

.rangkuman-title{
    color: var(--accent);
    font-family: Arial, Helvetica, sans-serif;
    font-size: 40px;
    margin: 15px, 0;

}

.rangkuman-content{
    color: black;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 30px;
    text-align: left;
}

.stok-menu-btn{
    width: 820px;
    height: 100px;
    background-color:var(--accent2);
    color: var(--bgcolor);
    font-family:Arial, Helvetica, sans-serif;
    font-size: 30px;
    font-weight: bold;
    border-radius: 25px;
    border: 1px solid #F0E3D1;
    box-shadow: 0 5px 15px rgba(70, 30, 0, 0.12);
    grid-column: 1 / -1;
    width: 100%;
    height: 100px;
}
    </style>
</head>
<body>
    <header>
        <div id ="dashboard-header">

            <div id="logo">
                <img src="images/logo.png.png" alt="saraslice logo" style="width:auto; height: 100px; margin: 20px;">
            </div>
            <h1 class="dashboard-title">SaraSlice <span style="color:var(--color1); background-color:var(--accent);">Dashboard</span> (˶˃ ᵕ ˂˶)</h1>
        </div>
</header>
    

<main class = "dashboard-content">
    <section class ="rangkuman-container">
        
    <div class = "rangkuman-card">
            <h1 class = "rangkuman-title"> 
                Total Penjualan
            </h1>
            <p class = "rangkuman-content">
               Rp {{ number_format($totalPenjualan, 0, ',', '.')}}
            </p>
</div> 

<div class = "rangkuman-card">
            <h1 class = "rangkuman-title"> 
                Peringkat Menu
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