<!-- <!DOCTYPE html>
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
</html> -->


    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>SaraSlice Dashboard</title>

<style> 

* {
    box-sizing: border-box;
}

html, body{
    margin: 0;
    padding: 0;
    min-height: 100%;
    background-color: #fffee4;
    font-family: "Inter", Helvetica, sans-serif;
}

body{
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.dashboard-container{
  width: 100%;
  max-width: 1366px;
  min-height: 700px;
  position: relative;
  margin: auto;
}

.dashboard-logo{
    position: absolute;
    top: 25px;
    left: 32px;
    width: 89px;
    height: 89px;
    object-fit: cover;
}

.dashboard-name {
    position: absolute;
    top: 41px;
    left: 141px;
    font-weight: 700;
    color: #463b2b;
    font-size: 43px;
    letter-spacing: -1.5px;
}

.dashboard-tagline {
    position: absolute;
    top: 89px;
    left: 141px;
    font-style: italic;
    color: #463b2b;
    font-size: 16px;
}

.rangkuman-card{
    position: absolute;
    top: 209px;
    left: 6.95%;
    width: 40.85%;
    height: 282px;
    display: flex;
    flex-direction: column;
    background-color: #ffffff;
    overflow: hidden;
    border-radius: 22px;
    border: 1px solid #f0eadb;
    box-shadow: 0 6px 24px rgba(70, 59, 43, 0.09);
}

.rangkuman-title{
    margin-left: 29px;
    margin-top: 30px;
    font-weight: 700;
    color: #463b2b;
    font-size: 29px;
    letter-spacing: -0.7px;
}

.total-penjualan {
    margin-left: 29px;
    margin-top: 40px;
    font-weight: 700;
    color: #b20000;
    font-size: 55px;
    letter-spacing: -2px;
}

.update-note {
    margin-left: 29px;
    margin-top: auto;
    margin-bottom: 25px;
    font-style: normal;
    color: #a49a89;
    font-size: 13px;
}

.ranking-card {
    position: absolute;
    top: 209px;
    right: 6.95%;
    width: 40.85%;
    height: 282px;
    display: flex;
    flex-direction: column;
    background-color: #ffffff;
    overflow: hidden;
    border-radius: 22px;
    border: 1px solid #f0eadb;
    box-shadow: 0 6px 24px rgba(70, 59, 43, 0.09);
}

.ranking-list{
    margin-left: 29px;
    margin-top: 15px;
    font-style: normal;
    font-size: 20px;
    line-height: 1.8;
    color: #463b2b;
}

.logout-button{
    position: absolute;
    top: 41px;
    right: 32px;
    width: 105px;
    height: 76px;

    background-color: #e11b1b;
    border-radius: 39px;
    border: 1px solid #463b2b;

    box-shadow:
        -1.48px 4.43px 5.21px #e9e7b2,
        inset 1.48px -3.94px 5.61px #00000040;

    color: #ffffff;
    font-weight: 700;
    font-size: 15.7px;
    cursor: pointer;
}

.logout-button:hover {
    background-color: #bd1515;
}

.stock-button {
    position: absolute;
    top: 545px;
    left: 50%;
    transform: translateX(-50%);

    width: 284px;
    height: 78px;

    background-color: #ffae00;
    border-radius: 15px;
    border: none;

    box-shadow:
        -1.53px 4.58px 5.4px #e9e7b2,
        inset 1.53px -4.07px 5.81px #00000040;

    color: #fffee4;
    font-weight: 600;
    font-size: 32.6px;
    cursor: pointer;
}

.stock-button:hover {
    background-color: #e99d00;
}


</style>
</head>

<body>

<div class="dashboard-container">

    <img class="dashboard-logo" src="{{ asset('images/logo.png.png') }}" alt="SaraSlice Logo">

    <div class="dashboard-name">SaraSlice</div>

    <p class="dashboard-tagline">
        Every bite feels like the first one
    </p>


    <div class="rangkuman-card">

        <div class="rangkuman-title">
            Total Penjualan
        </div>

        <div class="total-penjualan">
            Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
        </div>

        <div class="update-note">
            *Updated every refresh
        </div>

    </div>

    <div class="ranking-card">

        <div class="rangkuman-title">
            Peringkat Menu
        </div>

        <div class="ranking-list">

            @foreach ($peringkatMenu as $menu)

                <div>
                    <span style="font-weight: bold">
                        {{ $menu->nama_menus }}
                    </span>
                    ~ {{ $menu->stok_menus }} stok
                </div>

            @endforeach

        </div>

        <div class="update-note">
            *Updated every refresh
        </div>

    </div>

    <button class="logout-button">
        Logout
    </button>

    <button class="stock-button" onclick="window.location.href='Menu.php'">
        Stok Menu
    </button>

</div>

</body>
</html>