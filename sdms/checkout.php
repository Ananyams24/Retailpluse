<?php
include 'includes/header.php';
include 'includes/nav.php';
include 'conn.php';

if (!isset($_SESSION['shop_owner_id'])) {
    header("Location: login.php");
    exit();
}

$shop_owner_id = $_SESSION['shop_owner_id'];
$stmt = $conn->prepare("
    SELECT 
        c.id as cart_id, 
        p.id as product_id, 
        p.name, 
        p.image, 
        p.sp_per_unit, 
        p.price, 
        p.is_offer_product, 
        p.cp_per_unit, 
        c.quantity 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.shop_owner_id = ?
");
$stmt->bind_param("i", $shop_owner_id);
$stmt->execute();
$result = $stmt->get_result();

$subtotal = 0;
$items = [];
while ($row = $result->fetch_assoc()) {
    $unit_price = ($row['is_offer_product'] == 1) ? $row['price'] : $row['sp_per_unit'];
    $row['subtotal'] = $unit_price * $row['quantity'];
    $subtotal += $row['subtotal'];
    $items[] = $row;
}

$tax = $subtotal * 0.05;
$shipping = ($subtotal > 0 && $subtotal < 500) ? 50 : 0;
$grand_total = $subtotal + $tax + $shipping;
?>

<div class="container-fluid bg-breadcrumb"
     style="background: url('img/payment.jpg') no-repeat center 40% / cover; height: 357px;">
    <div class="container text-center py-5" style="max-width: 500px">
        <br>
        <ol class="breadcrumb d-flex justify-content-center mb-0"></ol>
    </div>
</div>

<div class="container py-5">
    <h3 class="mb-4">Checkout</h3>
    <div class="row">
        <!-- Billing Info -->
        <div class="col-md-6">
            <div class="border p-4 rounded shadow-sm bg-light">
                <h5 class="mb-3">Billing Information</h5>
                <form id="checkout-form">
                    <div class="mb-3">
    <label for="phone" class="form-label">Phone Number</label>
    <input type="tel" id="phone" name="phone" class="form-control"
           placeholder="Enter your number"
           pattern="[0-9]{10}"
           title="Enter a valid 10-digit phone number"
           maxlength="10"
           required>
</div>
                    <div class="mb-3">
                        <label class="form-label">State</label>
                        <select name="state" id="state-select" class="form-select" required>
                            <option value="">Select State</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">District</label>
                        <select name="district" id="district-select" class="form-select" required>
                            <option value="">Select District</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Shipping Address</label>
                        <textarea name="address" rows="3" class="form-control" required></textarea>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-3">
                        <p>Payment<span>*</span></p>
                        <select id="payment_method" name="payment_method" class="form-select" required>
                            <option value="" disabled selected>Select Payment Method</option>
                            <option value="pending">Offline Payment</option>
                            <option value="paid">Online Payment</option>
                        </select>
                    </div>

                    <!-- Online Payment Options -->
                    <div class="mb-3" id="online_options" style="display:none;">
                        <label class="form-label">Select Online Payment Method</label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="payment_option" id="upi_option" value="upi">
                            <label class="form-check-label" for="upi_option">Pay via UPI</label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_option" id="card_option" value="card">
                            <label class="form-check-label" for="card_option">Pay via Debit/Credit Card</label>
                        </div>

                        <!-- UPI -->
                        <div id="upi_section" style="display:none;">
                            <div class="text-center">
                                <img src="uploads/gpay.jpg" alt="Scan QR to Pay" class="img-fluid mb-3" style="max-height:220px;">
                            </div>
                            <input type="text" id="upi_input" class="form-control" placeholder="Enter UPI Transaction ID">
                        </div>

                        <!-- Card -->
                        <div id="card_section" style="display:none;">
                            <div class="d-flex align-items-center mb-3">
                                <img src="uploads/Logo.jpg" alt="Payment Security" style="max-height:70px; max-width:170px;">
                                <span class="fw-bold text-muted ms-2">Secured by Razorpay</span>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Card Number</label>
                                <input type="text" id="card_number" class="form-control" placeholder="XXXX XXXX XXXX XXXX" maxlength="19">
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Expiry Date</label>
                                    <input type="text" id="expiry_date" class="form-control" placeholder="MM/YY" maxlength="5">
                                    <div id="expiry_error" class="text-danger small mt-1" style="display:none;"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">CVV</label>
                                    <input type="password" id="cvv" class="form-control" placeholder="XXX" maxlength="3">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Cardholder Name</label>
                                <input type="text" id="card_name" class="form-control" placeholder="Name on card">
                            </div>
                        </div>
                        <input type="hidden" name="transaction_id" id="transaction_id">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Place Order</button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-md-6">
            <div class="border p-4 rounded shadow-sm">
                <h5 class="mb-3">Your Order</h5>
                <?php foreach ($items as $item): ?>
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <img src="uploads/products/<?= htmlspecialchars($item['image']) ?>"
                             alt="<?= htmlspecialchars($item['name']) ?>"
                             style="width:60px;height:60px;object-fit:cover;border-radius:5px;">
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold"><?= htmlspecialchars($item['name']) ?></div>
                            <div>
                                <?php if ($item['is_offer_product'] == 1): ?>
                                    <span class="text-muted text-decoration-line-through">₹<?= number_format($item['sp_per_unit'],2) ?></span>
                                    <span class="text-danger fw-bold ms-2">₹<?= number_format($item['price'],2) ?></span>
                                <?php else: ?>
                                    <span class="fw-bold">₹<?= number_format($item['sp_per_unit'],2) ?></span>
                                <?php endif; ?>
                            </div>
                            <small class="text-muted">Qty: <?= $item['quantity'] ?></small>
                        </div>
                        <div class="fw-bold">₹<?= number_format($item['subtotal'],2) ?></div>
                    </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between mb-1"><strong>Subtotal</strong><span>₹<?= number_format($subtotal,2) ?></span></div>
                <div class="d-flex justify-content-between mb-1"><strong>Tax (5%)</strong><span>₹<?= number_format($tax,2) ?></span></div>
                <div class="d-flex justify-content-between mb-1"><strong>Shipping</strong><span><?= $shipping ? '₹50.00' : 'Free' ?></span></div>
                <hr>
                <div class="d-flex justify-content-between fs-5"><strong>Total</strong><strong>₹<?= number_format($grand_total,2) ?></strong></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
// --- STATE DATA SHORT (add more if needed) ---
const indiaDistricts = {
  "Andhra Pradesh": ["Anantapur","Chittoor","East Godavari","Guntur","Kadapa","Krishna","Kurnool","Nellore","Prakasam","Srikakulam","Visakhapatnam","Vizianagaram","West Godavari"],
  "Arunachal Pradesh": ["Anjaw","Changlang","Dibang Valley","East Kameng","East Siang","Kamle","Kra Daadi","Kurung Kumey","Lepa Rada","Lohit","Longding","Lower Dibang Valley","Lower Siang","Lower Subansiri","Namsai","Pakke-Kessang","Papum Pare","Shi Yomi","Siang","Tawang","Tirap","Upper Siang","Upper Subansiri","West Kameng","West Siang"],
  "Assam": ["Baksa","Barpeta","Biswanath","Bongaigaon","Cachar","Charaideo","Chirang","Darrang","Dhemaji","Dhubri","Dibrugarh","Dima Hasao","Goalpara","Golaghat","Hailakandi","Hojai","Jorhat","Kamrup","Kamrup Metropolitan","Karbi Anglong","Karimganj","Kokrajhar","Lakhimpur","Majuli","Morigaon","Nagaon","Nalbari","Sivasagar","Sonitpur","South Salmara-Mankachar","Tinsukia","Udalguri","West Karbi Anglong"],
  "Bihar": ["Araria","Arwal","Aurangabad","Banka","Begusarai","Bhagalpur","Bhojpur","Buxar","Darbhanga","East Champaran","Gaya","Gopalganj","Jamui","Jehanabad","Kaimur","Katihar","Khagaria","Kishanganj","Lakhisarai","Madhepura","Madhubani","Munger","Muzaffarpur","Nalanda","Nawada","Patna","Purnia","Rohtas","Saharsa","Samastipur","Saran","Sheikhpura","Sheohar","Sitamarhi","Siwan","Supaul","Vaishali","West Champaran"],
  "Chhattisgarh": ["Balod","Baloda Bazar","Balrampur","Bastar","Bemetara","Bijapur","Bilaspur","Dantewada","Dhamtari","Durg","Gariaband","Gaurela-Pendra-Marwahi","Janjgir-Champa","Jashpur","Kabirdham","Kanker","Kondagaon","Korba","Korea","Mahasamund","Mungeli","Narayanpur","Raigarh","Raipur","Rajnandgaon","Sukma","Surajpur","Surguja"],
  "Goa": ["North Goa","South Goa"],
  "Gujarat": ["Ahmedabad","Amreli","Anand","Aravalli","Banaskantha","Bharuch","Bhavnagar","Botad","Chhota Udaipur","Dahod","Dang","Devbhoomi Dwarka","Gandhinagar","Gir Somnath","Jamnagar","Junagadh","Kheda","Kutch","Mahisagar","Mehsana","Morbi","Narmada","Navsari","Panchmahal","Patan","Porbandar","Rajkot","Sabarkantha","Surat","Surendranagar","Tapi","Vadodara","Valsad"],
  "Haryana": ["Ambala","Bhiwani","Charkhi Dadri","Faridabad","Fatehabad","Gurugram","Hisar","Jhajjar","Jind","Kaithal","Karnal","Kurukshetra","Mahendragarh","Nuh","Palwal","Panchkula","Panipat","Rewari","Rohtak","Sirsa","Sonipat","Yamunanagar"],
  "Himachal Pradesh": ["Bilaspur","Chamba","Hamirpur","Kangra","Kinnaur","Kullu","Lahaul and Spiti","Mandi","Shimla","Sirmaur","Solan","Una"],
  "Jharkhand": ["Bokaro","Chatra","Deoghar","Dhanbad","Dumka","East Singhbhum","Garhwa","Giridih","Godda","Gumla","Hazaribagh","Jamtara","Khunti","Koderma","Latehar","Lohardaga","Pakur","Palamu","Ramgarh","Ranchi","Sahebganj","Seraikela Kharsawan","Simdega","West Singhbhum"],
  "Karnataka": ["Bagalkot","Ballari","Belagavi","Bengaluru Rural","Bengaluru Urban","Bidar","Chamarajanagar","Chikballapur","Chikkamagaluru","Chitradurga","Dakshina Kannada","Davanagere","Dharwad","Gadag","Hassan","Haveri","Kalaburagi","Kodagu","Kolar","Koppal","Mandya","Mysuru","Raichur","Ramanagara","Shivamogga","Tumakuru","Udupi","Uttara Kannada","Vijayapura","Yadgir"],
  "Kerala": ["Alappuzha","Ernakulam","Idukki","Kannur","Kasaragod","Kollam","Kottayam","Kozhikode","Malappuram","Palakkad","Pathanamthitta","Thiruvananthapuram","Thrissur","Wayanad"],
  "Madhya Pradesh": ["Agar Malwa","Alirajpur","Anuppur","Ashoknagar","Balaghat","Barwani","Betul","Bhind","Bhopal","Burhanpur","Chhatarpur","Chhindwara","Damoh","Datia","Dewas","Dhar","Dindori","Guna","Gwalior","Harda","Hoshangabad","Indore","Jabalpur","Jhabua","Katni","Khandwa","Khargone","Mandla","Mandsaur","Morena","Narsinghpur","Neemuch","Niwari","Panna","Raisen","Rajgarh","Ratlam","Rewa","Sagar","Satna","Sehore","Seoni","Shahdol","Shajapur","Sheopur","Shivpuri","Sidhi","Singrauli","Tikamgarh","Ujjain","Umaria","Vidisha"],
  "Maharashtra": ["Ahmednagar","Akola","Amravati","Aurangabad","Beed","Bhandara","Buldhana","Chandrapur","Dhule","Gadchiroli","Gondia","Hingoli","Jalgaon","Jalna","Kolhapur","Latur","Mumbai City","Mumbai Suburban","Nagpur","Nanded","Nandurbar","Nashik","Osmanabad","Palghar","Parbhani","Pune","Raigad","Ratnagiri","Sangli","Satara","Sindhudurg","Solapur","Thane","Wardha","Washim","Yavatmal"],
  "Manipur": ["Bishnupur","Chandel","Churachandpur","Imphal East","Imphal West","Jiribam","Kakching","Kamjong","Kangpokpi","Noney","Pherzawl","Senapati","Tamenglong","Tengnoupal","Thoubal","Ukhrul"],
  "Meghalaya": ["East Garo Hills","East Jaintia Hills","East Khasi Hills","North Garo Hills","Ri Bhoi","South Garo Hills","South West Garo Hills","South West Khasi Hills","West Garo Hills","West Jaintia Hills","West Khasi Hills"],
  "Mizoram": ["Aizawl","Champhai","Hnahthial","Khawzawl","Kolasib","Lawngtlai","Lunglei","Mamit","Saiha","Saitual","Serchhip"],
  "Nagaland": ["Chümoukedima","Dimapur","Kiphire","Kohima","Longleng","Mokokchung","Mon","Noklak","Peren","Phek","Shamator","Tuensang","Wokha","Zünheboto"],
  "Odisha": ["Angul","Balangir","Balasore","Bargarh","Bhadrak","Boudh","Cuttack","Deogarh"]
};

// Validate expiry date globally
function validateExpiryDate() {
    const expiryInput = document.getElementById('expiry_date');
    const expiryError = document.getElementById('expiry_error');
    const value = expiryInput.value.trim();
    expiryError.style.display = 'none';
    expiryInput.classList.remove('is-invalid');

    if (!/^\d{2}\/\d{2}$/.test(value)) return false;

    const [monthStr, yearStr] = value.split('/');
    const month = parseInt(monthStr,10);
    const year = parseInt('20'+yearStr,10);
    const now = new Date();
    const curYear = now.getFullYear();
    const curMonth = now.getMonth()+1;

    if(month<1 || month>12) return false;
    if(year<curYear || (year===curYear && month<curMonth)) return false;
    return true;
}

document.addEventListener("DOMContentLoaded", () => {
    // Populate states
    const stateSelect = document.getElementById("state-select");
    const districtSelect = document.getElementById("district-select");
    for (const st in indiaDistricts){
        let opt=document.createElement("option");
        opt.value=st; opt.textContent=st;
        stateSelect.appendChild(opt);
    }
    stateSelect.addEventListener("change", () => {
        districtSelect.innerHTML = '<option value="">Select District</option>';
        (indiaDistricts[stateSelect.value]||[]).forEach(d => {
            let o=document.createElement("option");
            o.value=d; o.textContent=d;
            districtSelect.appendChild(o);
        });
    });

    const paymentSelect = document.getElementById('payment_method');
    const onlineOptions = document.getElementById('online_options');
    const upiOption = document.getElementById('upi_option');
    const cardOption = document.getElementById('card_option');
    const upiSection = document.getElementById('upi_section');
    const cardSection = document.getElementById('card_section');

    paymentSelect.addEventListener('change', () => {
        onlineOptions.style.display = (paymentSelect.value === 'paid') ? 'block' : 'none';
        upiSection.style.display = 'none';
        cardSection.style.display = 'none';
    });

    document.querySelectorAll('input[name="payment_option"]').forEach(radio=>{
        radio.addEventListener('change', () => {
            upiSection.style.display = upiOption.checked ? 'block' : 'none';
            cardSection.style.display = cardOption.checked ? 'block' : 'none';
        });
    });

    // Card number spacing
    document.getElementById('card_number').addEventListener('input', e=>{
        let v=e.target.value.replace(/\D/g,'').slice(0,16);
        e.target.value = v.replace(/(.{4})/g,'$1 ').trim();
    });

    // Submit
    const form = document.getElementById('checkout-form');
    form.addEventListener('submit', e=>{
        e.preventDefault();
        const transactionIdInput = document.getElementById('transaction_id');

        if(paymentSelect.value === 'paid'){
            const paymentOption = document.querySelector('input[name="payment_option"]:checked');
            if(!paymentOption){
                Swal.fire('Error','Select UPI or Card.','error');
                return;
            }
            if(paymentOption.value==='upi'){
                const upiId=document.getElementById('upi_input').value.trim();
                if(!upiId){ Swal.fire('Error','Enter UPI transaction ID.','error'); return; }
                transactionIdInput.value = upiId;
            } else {
                const cardNum=document.getElementById('card_number').value.replace(/\s+/g,'');
                const cvv=document.getElementById('cvv').value.trim();
                if(!/^\d{16}$/.test(cardNum)){ Swal.fire('Error','Card number must be 16 digits.','error'); return; }
                if(!/^\d{3}$/.test(cvv)){ Swal.fire('Error','CVV must be 3 digits.','error'); return; }
                if(!validateExpiryDate()){ Swal.fire('Error','Check expiry date.','error'); return; }
                transactionIdInput.value = `Card: ${cardNum}`;
            }
        }

        fetch('place_order.php', {method:'POST', body:new FormData(form)})
        .then(r=>r.json()).then(data=>{
            if(data.success){
                Swal.fire('Order Placed!',data.message,'success')
                .then(()=>window.location='my_orders.php');
            } else {
                Swal.fire('Oops!',data.message,'error');
            }
        }).catch(err=>{
            Swal.fire('Error','Something went wrong!','error');
            console.error(err);
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
