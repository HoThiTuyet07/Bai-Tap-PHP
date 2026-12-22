
<?php
    include 'header.php';
    require_once("../model/connect.php");
    error_reporting(2);

    // Thông báo xóa sản phẩm
    if (isset($_GET['ps'])) {
        echo "<script>alert('Bạn đã xóa sản phẩm thành công!');</script>";
    }

    if (isset($_GET['pf'])) {
        echo "<script>alert('Không thể xóa sản phẩm!');</script>";
    }

    // Thông báo thêm sản phẩm
    if (isset($_GET['addps'])) {
        echo "<script>alert('Bạn đã thêm sản phẩm thành công!');</script>";
    }

    if (isset($_GET['addpf'])) {
        echo "<script>alert('Thêm sản phẩm thất bại!');</script>";
    }

    // Lấy danh sách sản phẩm
    $sql = "SELECT * FROM products ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
?>

<!-- CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

/* ===== TỔNG THỂ ===== */
#page-wrapper {
    background: #f4f6fa;
    min-height: 100vh;
    padding: 25px;
    font-family: Arial, sans-serif;
}

/* ===== TIÊU ĐỀ ===== */
.page-heading {
    margin-bottom: 25px;
}

.page-heading h1 {
    font-size: 30px;
    font-weight: 700;
    color: #263247;
    border: none;
    margin: 10px 0;
}

.page-heading p {
    color: #8993a4;
    font-size: 14px;
}

/* ===== KHUNG BẢNG ===== */
.product-card {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    border: 1px solid #edf0f5;
}

/* ===== THANH TIÊU ĐỀ BẢNG ===== */
.card-header-custom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 22px;
}

.card-header-custom h4 {
    font-size: 19px;
    font-weight: 700;
    color: #263247;
    margin: 0;
}

/* ===== NÚT THÊM ===== */
.btn-add-product {
    background: #e83e8c;
    color: white !important;
    padding: 11px 18px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-add-product:hover {
    background: #c92d75;
    text-decoration: none;
}

/* ===== BẢNG SẢN PHẨM ===== */
.table-responsive {
    border-radius: 8px;
}

#dataTables-example {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 0;
    background: white;
}

#dataTables-example thead th {
    background: #26364d;
    color: white;
    font-size: 13px;
    font-weight: 600;
    padding: 16px 12px;
    text-align: center;
    border: 1px solid #34455d;
    white-space: nowrap;
}

#dataTables-example tbody td {
    padding: 13px 12px;
    text-align: center;
    vertical-align: middle;
    font-size: 14px;
    color: #4b5565;
    border: 1px solid #edf0f4;
}

#dataTables-example tbody tr:nth-child(even) {
    background: #f8f9fc;
}

#dataTables-example tbody tr:hover {
    background: #f0f3fa;
    transition: 0.2s;
}

/* ===== ẢNH SẢN PHẨM ===== */
.product-image {
    width: 85px;
    height: 85px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #eee;
    padding: 3px;
    background: white;
}

.no-image {
    color: #aaa;
    font-size: 12px;
}

/* ===== TÊN SẢN PHẨM ===== */
.product-name {
    font-weight: 600;
    color: #263247;
    min-width: 150px;
}

/* ===== MÃ DANH MỤC ===== */
.category-label {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    background: #eeeaff;
    color: #6655c9;
    font-size: 12px;
    font-weight: 600;
}

/* ===== GIÁ ===== */
.product-price {
    color: #263247;
    font-weight: 600;
    white-space: nowrap;
}

/* ===== NÚT SỬA VÀ XÓA ===== */
.action-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    width: 35px;
    height: 35px;
    border-radius: 7px;
    text-decoration: none;
    transition: 0.2s;
}

.edit-btn {
    background: #e8f2ff;
    color: #2878d0;
}

.edit-btn:hover {
    background: #2878d0;
    color: white;
}

.delete-btn {
    background: #fff0f0;
    color: #dc3545;
}

.delete-btn:hover {
    background: #dc3545;
    color: white;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    #page-wrapper {
        padding: 12px;
    }

    .product-card {
        padding: 12px;
    }

    .page-heading h1 {
        font-size: 24px;
    }
}

</style>


<!-- ===== NỘI DUNG TRANG ===== -->
<div id="page-wrapper">

    <div class="container-fluid">

        <!-- TIÊU ĐỀ -->
        <div class="page-heading">

            <h1>
                <i class="fa-solid fa-box-open" style="color:#e83e8c;"></i>
                Danh sách sản phẩm
            </h1>

            <p>Quản lý và theo dõi tất cả sản phẩm của cửa hàng.</p>

        </div>


        <!-- KHUNG QUẢN LÝ -->
        <div class="product-card">

            <!-- HEADER BẢNG -->
            <div class="card-header-custom">

                <div>
                    <h4>Thông tin sản phẩm</h4>
                    <small style="color:#8993a4;">
                        Danh sách sản phẩm hiện có trong cửa hàng
                    </small>
                </div>

                <a href="product-add.php" class="btn-add-product">
                    <i class="fa-solid fa-plus"></i>
                    Thêm sản phẩm
                </a>

            </div>


            <!-- BẢNG -->
            <div class="table-responsive">

                <table class="table table-bordered table-hover"
                       id="dataTables-example">

                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên sản phẩm</th>
                            <th>Mã danh mục</th>
                            <th>Hình ảnh</th>
                            <th>Giá</th>
                            <th>Giảm giá</th>
                            <th>Chỉnh sửa</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                        $stt = 1;

                        if ($result) {

                            while ($row = mysqli_fetch_assoc($result)) {

                                if (empty($row['image'])) {
                                    $thumbImage = "";
                                } else {
                                    $thumbImage = "../" . $row['image'];
                                }
                    ?>

                        <tr>

                            <!-- STT -->
                            <td>
                                <?php echo $stt++; ?>
                            </td>

                            <!-- TÊN -->
                            <td class="product-name">
                                <?php echo htmlspecialchars($row['name']); ?>
                            </td>

                            <!-- DANH MỤC -->
                            <td>
                                <span class="category-label">
                                    <?php echo htmlspecialchars($row['category_id']); ?>
                                </span>
                            </td>

                            <!-- HÌNH ẢNH -->
                            <td>

                                <?php if (!empty($thumbImage)) { ?>

                                    <img
                                        src="<?php echo htmlspecialchars($thumbImage); ?>"
                                        class="product-image"
                                        alt="Ảnh sản phẩm"
                                    >

                                <?php } else { ?>

                                    <span class="no-image">
                                        Chưa có ảnh
                                    </span>

                                <?php } ?>

                            </td>

                            <!-- GIÁ -->
                            <td class="product-price">
                                <?php echo number_format($row['price']); ?> đ
                            </td>

                            <!-- GIẢM GIÁ -->
                            <td>
                                <span style="color:#e83e8c;font-weight:600;">
                                    <?php echo htmlspecialchars($row['saleprice']); ?>%
                                </span>
                            </td>

                            <!-- CHỈNH SỬA -->
                            <td>

                                <a
                                    href="product-edit.php?idProduct=<?php echo $row['id']; ?>"
                                    class="action-btn edit-btn"
                                    title="Chỉnh sửa sản phẩm"
                                >
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                            </td>

                            <!-- XÓA -->
                            <td>

                                <a
                                    href="product-delete.php?idProducts=<?php echo $row['id']; ?>"
                                    class="action-btn delete-btn"
                                    title="Xóa sản phẩm"
                                    onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?')"
                                >
                                    <i class="fa-solid fa-trash"></i>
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
