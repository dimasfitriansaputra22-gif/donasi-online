<?php

namespace Database\Factories;

use App\Models\Campaign;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CampaignFactory extends Factory
{
    protected $model = Campaign::class;

    private $campaigns = [
        ['Bantu Pendidikan Anak Yatim Piatu', 'Kami mengumpulkan dana untuk membiayai pendidikan anak-anak yatim piatu agar mereka bisa bersekolah dan meraih cita-cita. Setiap donasi Anda akan digunakan untuk membeli peralatan sekolah, membayar biaya pendidikan, dan memastikan mereka mendapat gizi yang cukup.', 50000000, 28700000, 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=800&q=80'],
        ['Peduli Bencana Alam NTT', 'Gempa dan banjir bandang telah melanda wilayah NTT dan menyebabkan ribuan warga kehilangan tempat tinggal. Mari bersama kita bantu saudara-saudara kita dengan menyumbangkan dana untuk kebutuhan darurat, makanan, dan tempat pengungsian sementara.', 75000000, 39500000, 'https://images.unsplash.com/photo-1547683905-f686c993aae5?w=800&q=80'],
        ['Bangun Masjid Bersama di Pedalaman', 'Masyarakat desa di pedalaman Kalimantan sangat membutuhkan tempat ibadah yang layak. Saat ini mereka hanya menggunakan gubuk sederhana untuk beribadah. Bantu kami membangun masjid yang nyaman dan kokoh untuk mereka.', 120000000, 68000000, 'https://images.unsplash.com/photo-1564769610726-59cde7f57f1e?w=800&q=80'],
        ['Bantuan Kesehatan UMKM Terdampak COVID', 'Program bantuan untuk pelaku UMKM yang terdampak pandemi. Dana akan digunakan untuk membantu modal usaha agar mereka bisa bangkit kembali dan menghidupi keluarga mereka.', 30000000, 18900000, 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=800&q=80'],
        ['Beasiswa Mahasiswa Berprestasi Kurang Mampu', 'Program beasiswa untuk mahasiswa berprestasi namun dari keluarga tidak mampu agar bisa menyelesaikan kuliah tanpa khawatir biaya. Kami percaya bahwa setiap anak Indonesia berhak mendapat pendidikan terbaik.', 100000000, 55000000, 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&q=80'],
        ['Rumah Sakit Apung untuk Pulau Terpencil', 'Ribuan warga di pulau-pulau terpencil Indonesia tidak memiliki akses ke fasilitas kesehatan. Program rumah sakit apung ini akan menjadi solusi untuk memberikan layanan medis gratis bagi mereka.', 200000000, 134500000, 'https://images.unsplash.com/photo-1504813184591-01572f98c85f?w=800&q=80'],
        ['Air Bersih untuk Desa Terpencil', 'Krisis air bersih melanda ribuan desa di NTB. Anak-anak terpaksa berjalan jauh untuk mendapatkan air. Mari bantu kami membangun sumur dan sistem distribusi air bersih agar mereka bisa hidup lebih sehat.', 40000000, 22300000, 'https://images.unsplash.com/photo-1581090464777-f3220bbe1b8b?w=800&q=80'],
        ['Operasi Katarak Gratis Lansia Miskin', 'Ribuan lansia di pedesaan menderita katarak namun tidak mampu membayar biaya operasi. Donasi Anda akan membiayai operasi katarak gratis bagi mereka sehingga bisa melihat kembali dan beraktivitas normal.', 60000000, 41000000, 'https://images.unsplash.com/photo-1559757175-0eb30cd8c063?w=800&q=80'],
        ['Buku dan Perpustakaan untuk SD Terpencil', 'Banyak sekolah dasar di pedalaman Papua kekurangan buku pelajaran dan tidak memiliki perpustakaan. Program ini bertujuan mengumpulkan dan mengirimkan ribuan buku serta membangun perpustakaan mini di sekolah-sekolah tersebut.', 25000000, 12800000, 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=800&q=80'],
        ['Bantuan Pangan Keluarga Prasejahtera', 'Program bantuan pangan bulanan untuk 500 keluarga prasejahtera yang terdampak kenaikan harga bahan pokok. Setiap donasi Rp 250.000 dapat memenuhi kebutuhan pangan satu keluarga selama satu bulan.', 50000000, 31500000, 'https://images.unsplash.com/photo-1579113800032-c38bd7635818?w=800&q=80'],
    ];

    public function definition(): array
    {
        $data = $this->faker->unique()->randomElement($this->campaigns);
        $slug = Str::slug($data[0]) . '-' . $this->faker->numberBetween(100, 999);

        return [
            'title'          => $data[0],
            'slug'           => $slug,
            'description'    => $data[1],
            'target_amount'  => $data[2],
            'current_amount' => 0,
            'end_date'       => $this->faker->dateTimeBetween('+1 month', '+3 months'),
            'image'          => $data[4],
            'status'         => 'active',
        ];
    }
}
