<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Voting Kandidat</title>
<style>
    body {
        font-family: Arial, sans-serif;
        padding: 20px;
        min-height: 100vh;
        background: linear-gradient(to bottom, #810009ff 0%, #ffffff 100%);
    }
    h2 {
       color: #c7e1e4ff;
        margin-bottom: 20px;
        text-align: center;
    }
    form {
        background: white;
        padding: 25px;
        border-radius: 8px;
        max-width: 500px;
        margin: auto;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .kandidat {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
    }
    input[type="radio"] {
        margin-right: 15px;
        cursor: pointer;
        transform: scale(1.3);
        flex-shrink: 0;
    }
    label.kandidat-info {
        display: flex;
        align-items: flex-start;
        cursor: pointer;
        flex-grow: 1;
    }
    label.kandidat-info img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        margin-right: 15px;
        border: 1px solid #ddd;
        flex-shrink: 0;
    }
    .kandidat-text {
        display: flex;
        flex-direction: column;
    }
    .kandidat-text p.name {
        margin: 0 0 5px 0;
        font-weight: 600;
        color: #444;
        font-size: 1.1em;
    }
    .kandidat-text p.visi-misi {
        margin: 0;
        color: #666666ff;
        font-size: 0.9em;
        line-height: 1.3em;
        max-width: 350px;
    }
    button {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 5px;
        font-size: 1em;
        cursor: pointer;
        transition: background-color 0.3s ease;
        display: block;
        margin: 20px auto 0 auto;
    }
    button:hover {
        background-color: #0056b3;
    }
</style>
</head>
<body>
<h2>Voting Kandidat</h2>

<form method="POST" action="{{ route('vote.submit') }}">
    @csrf

    <div class="kandidat">
        <input type="radio" id="ganjar" name="kandidat_id" value="1" required>
        <label for="ganjar" class="kandidat-info">
            <img src="{{ asset('/images/ganjar.jpeg') }}" alt="Ganjar">
            <div class="kandidat-text">
                <p class="name">01.Ganjar-Mahfud</p>
                <p class="visi-misi">
                    Visi: Mewujudkan Indonesia yang adil dan makmur.<br>
                    Misi: Peningkatan kualitas pendidikan dan kesehatan nasional.
                </p>
            </div>
        </label>
    </div>

    <div class="kandidat">
        <input type="radio" id="prabsky" name="kandidat_id" value="2" required>
        <label for="prabsky" class="kandidat-info">
            <img src="{{ asset('/images/prabsky.jpeg') }}" alt="Prabowo">
            <div class="kandidat-text">
                <p class="name">02.Prabowo-Gibran</p>
                <p class="visi-misi">
                    Visi: Indonesia yang berdaulat dan sejahtera.<br>
                    Misi: Mendorong pembangunan ekonomi berkelanjutan dan pemerataan.
                </p>
            </div>
        </label>
    </div>
     <div class="kandidat">
        <input type="radio" id="dipsky" name="kandidat_id" value="3" required>
        <label for="dipsky" class="kandidat-info">
            <img src="{{ asset('/images/dipsky.jpeg') }}" alt="Dipsky">
            <div class="kandidat-text">
                <p class="name">03.Ahok-Pramono</p>
                <p class="visi-misi">
                    Visi: Menuju indonesia aman dan makmur.<br>
                    Misi: Memberantas korupsi dan mendorong ekonomi.
                </p>
            </div>
        </label>
    </div>

    <button type="submit">Vote</button>
    
</form>

</body>
</html>
