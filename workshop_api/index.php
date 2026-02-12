<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aqua Product Manager</title>

<link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">

<style>

/* ========= RESET ========= */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Kanit',sans-serif;
}

/* ========= BODY ========= */
body{
    min-height:100vh;

    background:
        linear-gradient(120deg,#0ea5e9,#22d3ee,#0f172a);

    display:flex;
    flex-direction:column;
    align-items:center;
}

/* ========= HEADER ========= */
.header{
    width:100%;
    padding:22px 40px;

    background:rgba(0,0,0,0.25);
    backdrop-filter:blur(20px);

    display:flex;
    justify-content:space-between;
    align-items:center;

    box-shadow:0 5px 25px rgba(0,0,0,0.25);
}

.header h1{
    color:white;
    font-size:26px;
    font-weight:600;
    letter-spacing:1px;
}

/* ========= MAIN ========= */
.wrapper{
    width:1100px;
    margin-top:40px;
}

/* ========= FORM PANEL ========= */
.form-panel{
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(30px);

    padding:30px;
    border-radius:22px;

    display:flex;
    gap:18px;
    align-items:center;

    box-shadow:0 10px 40px rgba(0,0,0,0.25);
}

.form-panel input{
    flex:1;
    padding:14px 18px;

    border:none;
    border-radius:14px;

    background:rgba(255,255,255,0.85);
    font-size:15px;
}

.form-panel input:focus{
    outline:none;
    box-shadow:0 0 0 3px #22d3ee;
}

/* ========= BUTTON ========= */
.add-btn{
    padding:14px 26px;
    border:none;
    border-radius:14px;

    background:linear-gradient(45deg,#0284c7,#22d3ee);
    color:white;

    font-weight:600;
    cursor:pointer;

    transition:.3s;
}

.add-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(0,0,0,0.3);
}

/* ========= GRID ========= */
.product-grid{
    margin-top:30px;

    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
    gap:22px;
}

/* ========= CARD ========= */
.card{
    background:white;
    border-radius:18px;
    padding:20px;

    position:relative;

    box-shadow:0 8px 25px rgba(0,0,0,0.15);
    transition:.3s;
}

.card:hover{
    transform:translateY(-6px);
}

/* ========= TEXT ========= */
.product-name{
    font-size:18px;
    font-weight:600;
    color:#0f172a;
}

.price{
    margin-top:6px;
    font-size:15px;
    color:#0284c7;
    font-weight:500;
}

/* ========= ACTION BUTTONS ========= */
.btn{
    position:absolute;
    top:12px;

    border:none;
    padding:6px 12px;
    border-radius:10px;
    font-size:12px;
    cursor:pointer;
}

/* edit */
.edit{
    right:70px;
    background:#22d3ee;
    color:#083344;
}

/* delete */
.delete{
    right:12px;
    background:#ef4444;
    color:white;
}

.btn:hover{
    opacity:.85;
}

/* ========= EMPTY ========= */
.empty{
    grid-column:1/-1;
    text-align:center;
    padding:40px;
    background:rgba(255,255,255,0.6);
    border-radius:18px;
    color:#0f172a;
    font-weight:500;
}

</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <h1>🧊 ระบบจัดการสินค้า</h1>
</div>

<!-- CONTENT -->
<div class="wrapper">

    <!-- FORM -->
    <div class="form-panel">
        <input type="text" id="name" placeholder="ชื่อสินค้า">
        <input type="number" id="price" placeholder="ราคา">
        <button class="add-btn" id="submitBtn">เพิ่มสินค้า</button>
    </div>

    <!-- LIST -->
    <div class="product-grid" id="productList"></div>

</div>

<script>

/* ================= API ================= */
const API_URL = "./api/products.php";

let editId = null;

const nameInput = document.getElementById("name");
const priceInput = document.getElementById("price");
const submitBtn = document.getElementById("submitBtn");
const productList = document.getElementById("productList");

/* ===== เพิ่ม / แก้ไข ===== */
submitBtn.onclick = function(){

    const name = nameInput.value.trim();
    const price = priceInput.value.trim();

    if(!name || !price){
        alert("กรุณากรอกข้อมูลให้ครบ");
        return;
    }

    const method = editId ? "PUT" : "POST";

    const payload = editId
        ? {id:editId, product_name:name, price:price}
        : {product_name:name, price:price};

    fetch(API_URL,{
        method:method,
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify(payload)
    })
    .then(res=>res.json())
    .then(()=>{
        clearForm();
        loadProducts();
    });
};

/* ===== โหลดข้อมูล ===== */
function loadProducts(){

    fetch(API_URL)
    .then(res=>res.json())
    .then(data=>{

        productList.innerHTML="";

        if(!data || data.length===0){
            productList.innerHTML="<div class='empty'>ยังไม่มีสินค้า</div>";
            return;
        }

        data.forEach(p=>{

            const card=document.createElement("div");
            card.className="card";

            card.innerHTML=`
                <button class="btn delete">ลบ</button>
                <button class="btn edit">แก้ไข</button>
                <div class="product-name">${p.product_name}</div>
                <div class="price">${Number(p.price).toLocaleString()} บาท</div>
            `;

            /* ลบ */
            card.querySelector(".delete").onclick=()=>{
                if(confirm("ต้องการลบหรือไม่ ?")){
                    fetch(API_URL,{
                        method:"DELETE",
                        headers:{"Content-Type":"application/json"},
                        body:JSON.stringify({id:p.id})
                    }).then(loadProducts);
                }
            };

            /* แก้ไข */
            card.querySelector(".edit").onclick=()=>{
                nameInput.value=p.product_name;
                priceInput.value=p.price;
                editId=p.id;
                submitBtn.innerText="บันทึกการแก้ไข";
            };

            productList.appendChild(card);
        });

    });
}

/* ===== clear ===== */
function clearForm(){
    nameInput.value="";
    priceInput.value="";
    editId=null;
    submitBtn.innerText="เพิ่มสินค้า";
}

/* โหลดตอนเปิด */
loadProducts();

</script>

</body>
</html>
