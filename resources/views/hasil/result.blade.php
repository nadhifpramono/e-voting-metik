<style>
body {
      background: linear-gradient(to bottom, #810009ff 0%, #ffffff 100%);
}
.container {
    max-width: 700px;
    margin: 40px auto;
    padding: 20px;
    background: #f7f9fc;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    font-family: Arial, sans-serif;
}

/* Judul halaman */
h1 {
    text-align: center;
    margin-bottom: 30px;
    color: #c7e1e4ff;
}

/* List hasil */
.result-list {
    list-style: none;
    padding: 0;
}

.result-list li {
    background: #96dcfd3c;
    margin-bottom: 20px;
    padding: 20px;
    border-radius: 10px;
    border-left: 6px solid #007bff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

/* Nama kandidat */
.kandidat-name {
    font-size: 1.3rem;
    font-weight: bold;
    color: #007bff;
}

/* Total suara */
.total-votes {
    margin-top: 8px;
    font-size: 1rem;
    color: #444;
}
.vote-number {
    font-weight: bold;
    color: #e74c3c;
}

/* Tombol toggle */
.toggle-button {
    margin-top: 12px;
    background-color: #2d0d93ff;
    color: white;
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.2s ease;
}
.toggle-button:hover {
    background-color: #0056b3;
}

/* Daftar pemilih */
.vote-list {
    display: none; /* awalnya disembunyikan */
    margin-top: 12px;
    padding-left: 20px;
    font-size: 0.95rem;
    color: #333;
}
.vote-list ul {
    list-style: disc;
    padding-left: 20px;
}

</style>


<h1>Rekap Hasil Voting</h1>

<div class="container">

    <ul class="result-list">
        @foreach($results as $kandidat)
            <li>
                <strong class="kandidat-name">{{ $kandidat->name }}</strong>
                <div class="total-votes">
                    Total Suara: <span class="vote-number">{{ $kandidat->votes->count() }}</span>
                </div>

                <button class="toggle-button" onclick="showVoters('voters-{{ $kandidat->id }}')">
                    Lihat Pemilih
                </button>

                <div id="voters-{{ $kandidat->id }}" class="vote-list" style="display: none;">
                    <ul>
                        @foreach($kandidat->votes as $vote)
                            <li>{{ $vote->user->nama }} (Email: {{ $vote->user->email }})</li>
                        @endforeach
                    </ul>
                </div>
            </li>
        @endforeach
       <script>
    function showVoters(id) {
        let element = document.getElementById(id);
        if (element.style.display === "none" || element.style.display === "") {
            element.style.display = "block";
        } else {
            element.style.display = "none";
        }
    }
</script>
    </ul>
</div>
