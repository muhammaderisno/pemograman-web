B1. Output dan Penjelasan Program JavaScript

Bagian 1

let x = 5;
let y = '5';

console.log(x == y);
console.log(x === y);

Output:

true
false

Penjelasan:

Operator == hanya membandingkan nilai sehingga angka 5 dan string "5" dianggap sama.

Operator === membandingkan nilai dan tipe data. Karena number berbeda dengan string maka hasilnya false.

--------------------------------------------------

Bagian 2

let arr = [1, 2, 3, 4, 5];

let hasil = arr.filter(n => n % 2 === 0)
               .map(n => n * 10);

console.log(hasil);

Output:

[20, 40]

Penjelasan:

filter() mengambil angka genap yaitu 2 dan 4.

map() mengalikan setiap angka dengan 10.

2 × 10 = 20
4 × 10 = 40

--------------------------------------------------

Bagian 3

function greet(nama = 'Tamu') {
    return `Halo, ${nama}!`;
}

console.log(greet());
console.log(greet('Budi'));

Output:

Halo, Tamu!
Halo, Budi!

Penjelasan:

Parameter nama memiliki nilai default "Tamu". Jika fungsi dipanggil tanpa argumen maka akan menggunakan nilai default tersebut.