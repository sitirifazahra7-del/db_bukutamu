 <h1>List Data Buku Tamu</h1>
            <a href="index.php?p=create" class="btn btn-warning">Input Buku Tamu</a>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">Komentar</th>
                        <th scope="col">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        require 'koneksi.php';
                        $tampil = $koneksi->query("SELECT * FROM tamuu");
                        $no = 1;
                        while ($data = mysqli_fetch_assoc($tampil)){
                            $time = $data['date_created'];
                    ?>  
                        <tr>
                            <th scope="row"><?= $no++ ?></th>
                            <td><?= $data['nama'] ?> </td>
                            <td><?= $data['email'] ?> </td>
                            <td><?= $data['komentar'] ?> </td>
                            <td><?= date('d M y H:i:s', strtotime($time))  ?> </td>
                            <td>
                                <a href="index.php?id=<?= $data['id'] ?>&p=edit" class="btn btn-warning btn-sm">Edit</a>
                                <a onclick="return confirm('Apakah anda yakin untuk hapus?')" href="aksi.php?id=<?= $data['id'] ?>&aksi=hapus" class="btn btn-danger btn-sm">Hapus</a>
                            </td>
                        </tr> 
                    <?php } ?> 
                </tbody>
            </table>