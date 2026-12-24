
<?php
    include 'header.php';
    require_once("../model/connect.php");
    error_reporting(2);

    // Xóa sản phẩm
    if (isset($_GET['ps'])) {
        echo "<script>alert('Bạn đã xóa sản phẩm thành công!');</script>";
    }

    if (isset($_GET['pf'])) {
        echo "<script>alert('Không thể xóa sản phẩm!');</script>";
    }

    // Thêm sản phẩm
    if (isset($_GET['addps'])) {
        echo "<script>alert('Bạn đã thêm sản phẩm thành công!');</script>";
    }

    if (isset($_GET['addpf'])) {
        echo "<script>alert('Thêm sản phẩm thất bại!');</script>";
    }
?>

<style>
    body {
        background: #f4f6f9;
        font-family: Arial, sans-serif;
    }

    #page-wrapper {
        background: #f4f6f9;
        min-height: 100vh;
        padding: 25px;
    }

    .page-header {
        font-size: 28px;
        font-weight: bold;
        color: #263445;
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 15px;
        margin-top: 0;
        margin-bottom: 25px;
    }

    /* Khung bảng */
    .product-box {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.06);
    }

    /* Bảng */
    .product-table {
        width: 100%;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 10px;
    }

    .product-table thead {
        background: #34495e;
        color: white;
    }

    .product-table th {
        text-align: center;
        vertical-align: middle !important;
        padding: 15px !important;
        font-size: 14px;
        white-space: nowrap;
    }

    .product-table td {
        text-align: center;
        vertical-align: middle !important;
        padding: 13px !important;
        font-size: 14px;
    }

    .product-table tbody tr:hover {
        background: #fff8ed;
    }

    /* Hình ảnh */
    .product-img {
        width: 75px;
        height: 75px;
        object-fit: contain;
        border-radius: 6px;
        background: #f8f8f8;
        padding: 3px;
    }

    /* Nút thêm */
    .btn-add {
        background: #f0ad4e;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 6px;
        font-weight: bold;
        margin-bottom: 18px;
    }

    .btn-add:hover {
        background: #ec971f;
        color: white;
    }

    /* Nút chỉnh sửa */
    .btn-edit {
        color: #3498db;
        font-size: 18px;
        padding: 7px;
    }

    .btn-edit:hover {
        color: #21618c;
    }

    /* Nút xóa */
    .btn-delete {
        color: #e74c3c;
        font-size: 18px;
        padding: 7px;
    }

    .btn-delete:hover {
        color: #a93226;
    }

    .table-responsive {
        border: none;
    }
</style>

<!-- Nội dung trang -->
<div id="page-wrapper">
    <div class="container-fluid">

        <div class="product-box">

            <h1 class="page-header">Danh sách sản phẩm</h1>

            <a href="product-add.php" class="btn btn-add">
                <i class="fa fa-plus"></i> Thêm sản phẩm
            </a>

            <div class="table-responsive">

                <table class="table table-striped table-bordered table-hover product-table">

                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên sản phẩm</th>
                            <th>Mã danh mục</th>
                            <th>Hình ảnh</th>
                            <th>Giá</th>
                            <th>Giảm giá (%)</th>
                            <th>Chỉnh sửa</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                            $sql = "SELECT * FROM products ORDER BY id DESC";
                            $result = mysqli_query($conn, $sql);

                            if ($result) {
                                while ($row = mysqli_fetch_assoc($result)) {

                                    if ($row['image'] == null || $row['image'] == '') {
                                        $thumbImage = "";
                                    } else {
                                        $thumbImage = "../" . $row['image'];
                                    }
                        ?>

                        <tr>
                            <td><?php echo $row['id']; ?></td>

                            <td>
                                <?php echo htmlspecialchars($row['name']); ?>
                            </td>

                            <td><?php echo $row['category_id']; ?></td>

                            <td>
                                <?php if ($thumbImage != '') { ?>
                                    <img src="<?php echo htmlspecialchars($thumbImage); ?>"
                                         class="product-img"
                                         alt="Hình sản phẩm">
                                <?php } else { ?>
                                    <span>Chưa có ảnh</span>
                                <?php } ?>
                            </td>

                            <td>
                                <?php echo number_format($row['price']); ?> ₫
                            </td>

                            <td><?php echo $row['saleprice']; ?>%</td>

                            <td>
                                <a class="btn-edit"
                                   href="product-edit.php?idProduct=<?php echo $row['id']; ?>"
                                   title="Chỉnh sửa">
                                    <i class="fa fa-pencil"></i>
                                </a>
                            </td>

                            <td>
                                <a class="btn-delete"
                                   href="product-delete.php?idProducts=<?php echo $row['id']; ?>"
                                   title="Xóa"
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <?php
                                }
                            }
                        ?>

                    </tbody>

                </table>

            </div>
        </div>

    </div>
</div>
</body>
</html>
