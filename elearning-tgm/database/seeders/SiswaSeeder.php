<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('123456');

        // Pastikan semua 15 kelas (X.1-X.5, XI.1-XI.5, XII.1-XII.5) tersedia
        $daftarKelas = [
            'X.1', 'X.2', 'X.3', 'X.4', 'X.5',
            'XI.1', 'XI.2', 'XI.3', 'XI.4', 'XI.5',
            'XII.1', 'XII.2', 'XII.3', 'XII.4', 'XII.5',
        ];

        $kelasIds = [];
        foreach ($daftarKelas as $namaKelas) {
            $existing = DB::table('kelas')->where('nama_kelas', $namaKelas)->first();
            if ($existing) {
                $kelasIds[$namaKelas] = $existing->id_kelas;
            } else {
                $kelasIds[$namaKelas] = DB::table('kelas')->insertGetId([
                    'nama_kelas' => $namaKelas,
                    'id_wali_kelas' => null,
                ]);
            }
        }

        // Data Siswa Kelas X, XI, XII dari file Excel Absensi
        $dataSiswa = [
            'X.1' => [
                ['X101', 'Ahmad Fadhli Azka'], ['X102', 'Adilla Ramadhani Putri Silalahi'], ['X103', 'Alfath Bagus Sumarno'],
                ['X104', 'Anugrah Pratama'], ['X105', 'Arleta Velovia'], ['X106', 'Asfa Radyant Tsaqif'],
                ['X107', 'Bintang Dwi Purnama'], ['X108', 'Epifania Triastuti'], ['X109', 'Faishal Al Faridzi'],
                ['X110', 'Fariz Kurniawan'], ['X111', 'Fian Ananda Rizky'], ['X112', 'Hany Haqina Pratiwi'],
                ['X113', 'Irfan Deni Saputra'], ['X114', 'M. M. Setia Chandra Palapa'], ['X115', 'Nabila Karima Putri'],
                ['X116', 'Najib Abdul Ghani'], ['X117', 'Ratu Nafila Syakira Aurellya'], ['X118', 'Restu Jaya Lukito'],
                ['X119', 'Shifa Mutiara Insani'], ['X120', 'Zero Alfadli Akmal'],
            ],
            'X.2' => [
                ['X201', 'Ahmad Fikri Maulana'], ['X202', 'Adzra Tsamarah'], ['X203', 'Alfin Dwi Oktiandi'],
                ['X204', 'Alief Handika Pratama'], ['X205', 'Anugerah Rama Dhani'], ['X206', 'Aska Al Maula'],
                ['X207', 'Checillia Khanza Khanifah'], ['X208', 'Dafa Ramadhan Putra'], ['X209', 'Deri Febri Maulana'],
                ['X210', 'Fanysa Alfi Arfela'], ['X211', 'Farel Abi Amarta'], ['X212', 'Gagak kidung Asmara'],
                ['X213', 'Ike Thalisa'], ['X214', 'Joko Satrio'], ['X215', 'Marvel Fadhila Yusuf'],
                ['X216', 'Naysila'], ['X217', 'Noufal Akbar Zacky'], ['X218', 'Rizky Candra Pratama'],
                ['X219', 'Siska Dian Irawati'], ['X220', 'Wahyu Ananda'], ['X221', 'Zeanes Haranti'],
            ],
            'X.3' => [
                ['X301', 'Ahmad Musoli'], ['X302', 'Alda Khoirun Nisa'], ['X303', 'Alvin Helsa Saputra'],
                ['X304', 'Aqso Furqon Alfarizi'], ['X305', 'Bangun Riski Jaya Sipayung'], ['X306', 'Daffa Aditya Hutama'],
                ['X307', 'Dea Tri Ramadhani'], ['X308', 'Derly Pratama'], ['X309', 'Fahri Surya Hermawam'],
                ['X310', 'Fazzahra Latifa'], ['X311', 'Inal Anjani'], ['X312', 'Labib Fatih Khoiru Zadi'],
                ['X313', 'Muhammad Aqila Fikri'], ['X314', 'Muhammad Fadli Hafidzta'], ['X315', 'Nurul Latifah'],
                ['X316', 'Raditya Permana Hidayat'], ['X317', 'Reval Septa Aditama'], ['X318', 'Reysha Nanda Aprillia Berliansyah'],
                ['X319', 'Rizki Agung Ramadhan'], ['X320', 'Sabil Artanitza Pradipta'], ['X321', 'Suci Aulia Ramadhon'],
                ['X322', 'Yandika Geril'],
            ],
            'X.4' => [
                ['X401', 'Ahmad Shendi Andrean'], ['X402', "Alfinnatur Rofi'ah"], ['X403', 'Amelia Anisa Fitri'],
                ['X404', 'Andre Saputra'], ['X405', 'Ardan Alfiansyah'], ['X406', 'Bening Dwi Wibowo'],
                ['X407', 'Damarco Putra Burnio'], ['X408', 'Denna Futihatul Jannah'], ['X409', 'Dito Alvaro'],
                ['X410', 'Dzaky Alfadil Setiawan'], ['X411', 'Fatih Nur Rizky Pujianto'], ['X412', 'Febrian Utomo'],
                ['X413', 'Febriana Penantian'], ['X414', 'Hairipazha Pratama Dijaya'], ['X415', 'Kayla Jasinda Audrey Sakhi'],
                ['X416', 'Muhammad Farhan Zaki'], ['X417', 'Muhammad Rehan'], ['X418', 'Nazwa Mutiara Amanda'],
                ['X419', 'Rado Trianada'], ['X420', 'Reza Bintang Febrio'], ['X421', 'Titanio Alfarizzi'],
                ['X422', 'Umi Kalsum'], ['X423', 'Zabdan Rizqo Nahja'],
            ],
            'X.5' => [
                ['X501', 'Akbar Fitrah Al Rafif'], ['X502', 'Alifta Aufadhia'], ['X503', 'Amarul Biri'],
                ['X504', 'Ardiansyah'], ['X505', 'Bilal Faiz Habibi'], ['X506', 'David Chandra May Farel'],
                ['X507', 'Desnia Putri'], ['X508', 'Fadhil Mucholiz'], ['X509', 'Fadhlan Ubaidillah'],
                ['X510', 'Fery Fernando'], ['X511', 'Gesha Melinda'], ['X512', 'Handitya Afnan Muzakki'],
                ['X513', 'Muhammad Gugus Kalima Alam'], ['X514', 'Muhammad Ryan Kurniawan'], ['X515', 'Muhammad Yusuf Al Kholid'],
                ['X516', 'Mutik Kumala'], ['X517', 'Nazulya Agustina'], ['X518', 'Samantha Elsa Pramudya'],
                ['X519', 'Tri Bagus Arya'], ['X520', 'Ummi Maryama'], ['X521', 'Yurika Aninda Arsant'],
                ['X522', 'Zacky Adinata'],
            ],
            'XI.1' => [
                ['1980', 'Abel Aprilin Aritonang'], ['1981', 'Adil Eka Pratama'], ['1982', 'Alief Surya Al Islama'],
                ['2032', 'Andin Santika Agustin'], ['1983', 'Celsen Giandra Aldiansyah'], ['2036', 'Desta Evilita Kurnia'],
                ['2086', 'Dilvi Cantika'], ['2064', 'Fahrullah Devgan Febrian'], ['2040', "Irsad Al' Ibaad Pradana"],
                ['2068', 'Jerry Calvaro'], ['2015', 'Jesica Azura Putri'], ['2091', 'Khanza Nailah Putri'],
                ['2093', 'Marsha Nur Azizah'], ['2019', 'Maula Tajul Arifin'], ['2044', 'Muhammad Aldi Putra Yusuf'],
                ['2020', 'Muhammad Rafi Pratama'], ['1999', 'Oktavia Ananda'], ['2099', 'Putri Adelia Maharani'],
                ['2100', 'Qinan Habibi Alby'], ['2024', 'Rima Oktavia'], ['2052', 'Satria Bagus Prata'],
                ['2026', 'Siti Fauziyah Safitri'], ['2005', 'Zesen Putra Pratama'], ['2080', 'Zofiqcal'],
            ],
            'XI.2' => [
                ['2006', 'Adelia Dewi Sartika Heriono'], ['2031', 'Agung Saputra'], ['2082', 'Alif Panji Pratama'],
                ['2008', 'Aninndya Putri Azizah'], ['2035', 'Dadiel Christiano Aiveroe Sipayung'], ['2088', 'Efiana Ramadhani'],
                ['2012', 'Fazriel Candra Dinata'], ['2039', 'Gracia Audita Christiany'], ['2090', 'Javier Athamessi'],
                ['2041', 'Julia Rizka Anggraini'], ['2069', 'Kansa Kiran Paramarta'], ['2042', 'Leo Muhammad Iqbal Alvaro'],
                ['2043', 'Lola Amelia'], ['2017', 'M. Asyraf Dhaifullah'], ['2094', 'Muhamad Ilham Akbar'],
                ['2095', 'Muhammad Irfan Al Rasyid Handoko'], ['2046', 'Muhammad Ridho Pratama'], ['2047', 'Olivia Vita Andriyani'],
                ['2000', 'Putri Amalia Safifa'], ['2001', 'Rehan Tri Saputra'], ['2002', 'Shafa Regita Sari'],
                ['2053', 'Stevany Nazwa Afifah'], ['2078', 'Tegar Ramadhan'], ['2004', 'Vika Aurellia'],
                ['2030', 'Zeylan Herlambang'],
            ],
            'XI.3' => [
                ['2081', 'Afra Najla Syaifudin'], ['2057', 'Ahmad Andri Saputra'], ['2034', 'Bagus Satrio Piningit'],
                ['2061', 'Dani Pratama'], ['1989', 'Flora Sofyanti'], ['2065', 'Gede Diva Sidantha'],
                ['2014', 'Gladis Sintya Ramadani'], ['2066', 'I Made Bayu Giri Ardana'], ['2067', 'Indri Nanda Anggraini'],
                ['1991', 'Jaya Marga'], ['1993', 'Komang Deva Purwate'], ['2071', 'Lutfia Zahra Talita'],
                ['2018', 'Malvino Pratama'], ['1995', 'Muhammad Zidane Pratama'], ['1997', 'Muhammad Nicho Prawira'],
                ['2021', 'Ni Komang Aulia Putri'], ['2074', 'Okta Soviyani'], ['2075', 'Puji Rahmawati'],
                ['2048', 'Putri Septa Matriyanda'], ['2023', 'Rendi Firmansyah'], ['2003', 'Sifaul Jannah'],
                ['2027', 'Syifa Nur Aini'], ['2104', 'Wayan Rangga Saputra'], ['2054', 'Zelin Erinda'],
                ['2055', 'Zhio Rizky Pratama'],
            ],
            'XI.4' => [
                ['2056', 'Adelina Maharani'], ['2033', 'Aura Stiya Wati'], ['2084', 'Cahaya Ramadhani'],
                ['2009', 'Chika Marshanda'], ['2010', 'Choky Ramadani'], ['2087', 'Dody Malik'],
                ['2063', 'Edo Saputra'], ['2011', 'Fachri Hamzah'], ['2038', 'Fardhan Aditya Pratama'],
                ['1987', 'Farhan Rahcelda'], ['1988', 'Febbyola Dwi Putri'], ['1994', 'Krisna Nata Legawa'],
                ['2045', 'Muhammad Dwi Ferdinan'], ['2073', 'Nofri Rizki Aji Saputra'], ['2022', 'Radita Aldo Muhrobin'],
                ['2049', 'Rafa Rian Pratama'], ['2101', 'Rama Renaldy Putra Pratama'], ['2050', 'Respi Najwa Anjelita'],
                ['2102', 'Sifa Aulia Fenisa'], ['2079', 'Vanessa Maylita Anggi'], ['2029', 'Zafira Arnosa'],
                ['2105', 'Tyrta Caesar Andani'],
            ],
            'XI.5' => [
                ['2059', 'Atifa Larasati'], ['2083', 'Aura Tyas Alfira'], ['2060', 'Chandra Prasetia'],
                ['1984', 'Devia Lefsy Anggraini'], ['2085', 'Diky Andi Saputra'], ['2062', 'Duta Al- Mubarok'],
                ['1985', 'Egi Tias Renata'], ['2089', 'Farel Andesta Pratama'], ['2013', 'Fernando Yunus'],
                ['1992', 'Jihan Aqila Mutaqinah'], ['2070', 'Leviand Arie Mukhti'], ['1996', 'Muhammad Naufal Ramadhan'],
                ['2072', 'Nando Satria Sanjaya'], ['2096', 'Nathan Nael Orlanda Pratama'], ['2098', "Obiet Mu'aji Pangestu"],
                ['2051', 'Roby Ferdiansyah Sulmadi'], ['2076', 'Satria Alif Ramadhan'], ['2028', 'Trilia Adesta'],
                ['2103', 'Verda Anastasya Ramadhani'],
            ],
            'XII.1' => [
                ['1839', 'AHMAD GUNTORO'], ['1869', 'ANANDA DWI PRAYOGA'], ['1898', 'ARTALITA HARYEN'],
                ['1926', 'BAYU HANDOKO'], ['1901', 'DEVA SAPUTRI'], ['1903', 'FAJAR FERDIANSYAH'],
                ['1876', 'FEBI MARIA YOLANDA'], ['1931', 'GERALDA PUTRI SEPTIANI'], ['1932', 'HASAN WAL FADLY'],
                ['1879', 'KESYA AZZAHRA'], ['1853', 'MAYSI NUR FADILLAH'], ['1963', 'MUHAMAD ALFA REZA'],
                ['1937', 'MUHAMMAD KYAN'], ['1965', 'MUHAMMAD NASRUDIN'], ['1886', 'REHAN ADI PRATAMA'],
                ['1941', 'REKI RAMA DENI'], ['1859', 'RESTI LIANA ANINDITA'], ['1861', 'SALMAN ALFARISY'],
                ['1890', 'SHELVIA AGESTINA'], ['1944', 'SYAHFIRA MUTIARA NIRWANA'], ['1972', 'SYAHIRA NUR ALFINA'],
                ['1850', 'WAYAN GALIH JULIAWAN'],
            ],
            'XII.2' => [
                ['1894', 'ADIL EKLESIA JAYA'], ['1867', 'AHMAD KHOIRUL ANAM'], ['1897', 'ANAS SYARIAL HAFIZ'],
                ['1872', 'CINDA NURI LUTFIA'], ['1874', 'DEVANGGA PRIADINATA'], ['1956', 'EGA DWI SAPUTRA'],
                ['1904', 'FIYANESYA'], ['1960', 'HUMA AULIA PUTRI'], ['1878', 'ISKANDAR MIRZA'],
                ['1906', 'JODI ANDITO'], ['1852', 'M. ALDO PRATAMA YUSUF'], ['1881', 'MEXIS DEALOVA'],
                ['1909', 'MEYCI AULIA'], ['1855', 'MUHAMMAD FARHAN FEBRIYANTO'], ['1883', 'MUHAMMAD HIDAYAT KUNAINI'],
                ['1975', 'NAFISAH ANGGRAINI'], ['1966', 'NI KETUT SINTA PUTRI'], ['1857', 'NICEN OKTAVIA'],
                ['1913', 'PRADA AULIA RAHMA'], ['1967', 'RADIT TRIA CANDIKA'], ['1942', 'RIZKA DARNITA'],
                ['1892', 'VELIN NUR SYAFA'], ['1946', 'WAYAN ALIT SUDI ARSANE'],
            ],
            'XII.3' => [
                ['1921', 'AGUNG NUGROHO'], ['1948', 'AGUNG PRATAMA'], ['1950', 'ANDIEN AGMEL AZ-ZAHRA'],
                ['1870', 'ARISA EFRINA'], ['1925', 'AULIA NAZWANISA'], ['1927', 'DELFITRI MULTIA RESTI'],
                ['1848', 'ERWIN ZHULIAN PRATAMA'], ['1905', 'GEDE ANDIKA'], ['1933', 'JONATAN PRANATA'],
                ['1961', 'KADAFI RIZKI PRATAMA'], ['1962', 'LUSIANA DELA PUTRI'], ['1964', 'MUHAMMAD FARHAN EFFENDI'],
                ['1938', 'NEFRIZALIA YOLANDA'], ['1887', 'RETNO SINTIA BELLA'], ['1915', 'RIMA AGUSTIN'],
                ['1888', 'RINZANI ANDY KURNIAWAN'], ['1889', 'SETIAWAN CATUR PAMUNGKAS'], ['1917', 'SHIFA AHNANTA SUKMA'],
                ['1945', 'TEGAR PERMANA PUTRA'], ['1973', 'TIRTA PANJI KUSUMA'], ['1919', 'WAHYU SUDRAJAT'],
                ['1920', 'ZAHRA NUR KALILA'], ['1974', 'ZUAN CLARISA NAZARINA'],
            ],
            'XII.4' => [
                ['1838', 'ABDEE FIRMANSYAH'], ['1949', 'ALDO PIRNANDO'], ['1923', 'ALYVIA NABELA ISNARAYA'],
                ['1843', "ARMA RIFA'I OKTAVIAN"], ['1979', 'CHANDRA ANGGER SEPHA'], ['1900', 'DEA LAURENT'],
                ['1954', 'DEDE CHANDRA IRAWAN'], ['1873', 'DEVA NADIRA'], ['1928', 'DUTAH HERLAMBANG'],
                ['1930', 'FAREL ANDHIKA BHAYANGKARA'], ['1849', 'FERY FEBRILIANSYAH'], ['1934', 'KURNIA NUR INDAH SARI'],
                ['1885', 'NUR AINI SAPUTRI'], ['1976', 'NUR HAYATI'], ['1858', 'RAFFI ALFARIZI'],
                ['1943', 'RIZKY RAMADHAN'], ['1971', 'SELIN KISYA ARINDA'], ['1864', 'UTAMA BAGUS SAPUTRA'],
            ],
            'XII.5' => [
                ['1841', 'ALFITO SAID AGIL'], ['1896', 'ALYA KHALISA ZAHIRA'], ['1978', 'ANAS FAUZI'],
                ['1952', 'ARGA SAPUTRA'], ['1844', 'CANTIKA ELVIRA'], ['1846', 'DESTANIA MARATUL SOLEHA'],
                ['1229', 'EKA AYU SAFITRI'], ['1875', 'FAHRI AHMAD ALFAREZY'], ['1958', 'FAREL NADO'],
                ['1877', 'FIKI ASWAN ASURA NANDI ANTO'], ['1907', 'KEYSHEIA NANDITA APRILLIA BERLIANSYAH'], ['1977', 'KHESYA FELIA PUTRI'],
                ['1940', 'PUTRI NADILA SASI KIRANA'], ['1975-2', 'RARA FADHILAH KALTSUM'], ['1860', 'RIDHO FERNANDO'],
                ['1918', 'SIO CESAR YUSUF EFFENDI'], ['1891', 'VAREL SURYA WIBOWO'],
            ],
        ];

        foreach ($dataSiswa as $namaKelas => $siswas) {
            $idKelas = $kelasIds[$namaKelas];
            foreach ($siswas as $s) {
                $nis = $s[0];
                $nama = $s[1];

                // Hindari duplikasi jika sudah ada
                if (DB::table('users')->where('username', $nis)->exists()) {
                    continue;
                }

                $uId = DB::table('users')->insertGetId([
                    'username' => $nis,
                    'name' => $nama,
                    'email' => strtolower($nis) . '@siswa.smatgm.sch.id',
                    'password' => $password,
                    'role' => 'siswa',
                ]);

                DB::table('siswa')->insert([
                    'id_user' => $uId,
                    'id_kelas' => $idKelas,
                    'nis' => $nis,
                    'nama_siswa' => $nama,
                ]);
            }
        }
    }
}
