var keyword = document.getElementById("keyword");
var button = document.getElementById("cari");
var isi = document.getElementById("container");


// event ketika keyword nya ditulis
keyword.addEventListener('input', function () {



    // buat objek ajax
    var ajax = new XMLHttpRequest()

    // cek kesiapan ajax
    ajax.onreadystatechange = function () {
        if (ajax.readyState == 4 && ajax.status == 200) {
            console.log(ajax.responseText)
            isi.innerHTML = ajax.responseText
        }
    }
    
    // eksekusi ajax
    // parameter pertama itu request method ,parameter kedua itu sumbernya,parameter ketiga itu async atau engga kalo true berarti async
    ajax.open('GET', 'ajax/mahasiswa.php?keyword=' + keyword.value, true)
    ajax.send()

})


