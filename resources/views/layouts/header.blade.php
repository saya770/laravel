<header style="
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    padding: 12px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
">
     <div style="flex: 1; text-align: center; font-size: 3rem; font-weight: bold; font-family: 'Poppins', sans-serif;">
        My Porto
    </div>
</header>
<nav>
    <ul>
        <li class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
            <a href="{{ route('beranda') }}">Beranda</a>
        </li>
        <li class="{{ request()->routeIs('datadiri') ? 'active' : '' }}">
            <a href="{{ route('datadiri') }}">Data Diri</a>
        </li>
        <li class="{{ request()->routeIs('aktivitas') ? 'active' : '' }}">
            <a href="{{ route('aktivitas.index') }}">Aktivitas</a>
        </li>
        <li class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
            <a href="{{ route('kontak') }}">Kontak</a>
        </li>
    </ul>   
</nav>
<style>
     nav ul {
    list-style-type: none;
    padding: 0;
    display: flex;
    gap: 20px;
    margin-top: 10px;
    align-items: center;
}


nav ul li a {
    font-family: Arial, sans-serif;
    text-decoration: none;
    color: rgb(102, 97, 97);
    padding: 12px 20px;
    border-radius: 8px;
    transition: all 0.3s ease;
    font-weight: 500;
    display: block;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}
nav ul li {
    position: relative;
}
        nav ul li a {
            font-weight: bold
            text-decoration: none;
            color: #dad9d9;
        }
        nav ul li.active a {
            font-weight: bold;
            font-size: 1rem;
            color: #ffffff;
        }
        body {
            background: 
    linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');
            }
</style>