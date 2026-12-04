<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nama   = htmlspecialchars(trim($_POST['nama']));
    $email  = htmlspecialchars(trim($_POST['email']));
    $subjek = htmlspecialchars(trim($_POST['subjek']));
    $pesan  = htmlspecialchars(trim($_POST['pesan']));


    if (empty($nama) || empty($email) || empty($subjek) || empty($pesan)) {
        echo "<script>alert('Mohon lengkapi semua kolom!'); window.location.href='kontak.html';</script>";
        exit();
    }
    
    $tujuan_email = "ean2cncl@gmail.com"; 
    $subject = "Pesan Baru dari Portofolio: $subjek";
        
    $isi_pesan = "Nama Pengirim: $nama\n";
    $isi_pesan .= "Email Pengirim: $email\n\n";
    $isi_pesan .= "Pesan:\n$pesan";

    
    $headers = "From: $email" . "\r\n" .
               "Reply-To: $email" . "\r\n" .
               "X-Mailer: PHP/" . phpversion();

    
    if (mail($tujuan_email, $subject, $isi_pesan, $headers)) {
        echo "<script>alert('Terima kasih $nama! Pesan Anda berhasil dikirim.'); window.location.href='kontak.html';</script>";
    } else {
        echo "<script>alert('Maaf, pesan gagal dikirim. Silakan coba lagi.'); window.location.href='kontak.html';</script>";
    }

} else {
    header("Location: kontak.html");
    exit();
}
?>