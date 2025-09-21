     <?php
error_reporting(E_ALL);
ini_set('log_errors', 1);
?>
     
        <section class="signup-form">
          <h3 class="h3 form-title">Create an Account</h3>

            <form action="register.php" method="POST" class="form" data-form>
            <div class="input-wrapper">
              <input type="text" name="fullname" class="form-input" placeholder="Full Name" required data-form-input>
         
<div class="custom-select-wrapper">
    <div class="custom-select form-input" data-select>
        <div class="select-value">Select Grade</div>
        <div class="select-icon">
            <ion-icon name="chevron-down"></ion-icon>
        </div>
        <ul class="select-options">  
            <li class="select-option" data-value="primary">Primary</li>
           <li class="select-option" data-value="preparatory">preparatory</li>
            <li class="select-option" data-value="Secondary">Secondary</li>
            <li class="select-option" data-value="Secondary-Literature">Secondary-Literature</li>
            <li class="select-option" data-value="Secondary-science">Secondary-science</li>
        </ul>
    </div>
</div>
<input type="hidden" name="educationalStage" id="educationalStage">

            
              <input type="email" name="email" class="form-input" placeholder="Email Address" required data-form-input>
              <input type="tel" name="phone" class="form-input" placeholder="Phone Number" required data-form-input>
              <input type="password" name="password" class="form-input" placeholder="Password" required data-form-input>
              <input type="password" name="confirm-password" class="form-input" placeholder="Confirm Password" required data-form-input>
            </div>

            <!-- <div class="password-strength">
              <p class="password-strength-text">Password Strength: <span id="password-strength">Weak</span></p>
              <div class="password-strength-bar">
                <div class="password-strength-fill" id="password-strength-fill"></div>
              </div>
            </div> -->

            <button class="form-btn" type="submit" data-form-btn>
              <ion-icon name="person-add"></ion-icon>
              <span>Sign Up</span>
            </button>
          </form>

          <!-- <div class="social-login">
            <p class="social-login-title">Or sign up with:</p>
            <ul class="social-login-list">
              <li class="social-login-item">
                <a href="#" class="social-login-link">
                  <ion-icon name="logo-facebook"></ion-icon>
                  <span>Facebook</span>
                </a>
              </li>
              <li class="social-login-item">
                <a href="#" class="social-login-link">
                  <ion-icon name="logo-google"></ion-icon>
                  <span>Google</span>
                </a>
              </li>
              <li class="social-login-item">
                <a href="#" class="social-login-link">
                  <ion-icon name="logo-microsoft"></ion-icon>
                  <span>Microsoft</span>
                </a>
              </li>
            </ul>
          </div> -->
        </section>
        
<script>
document.addEventListener("DOMContentLoaded", function () {
    const selectWrapper = document.querySelector(".custom-select");
    const selectValue = selectWrapper.querySelector(".select-value");
    const selectOptions = selectWrapper.querySelector(".select-options");
    const selectItems = selectWrapper.querySelectorAll(".select-option");
    const hiddenInput = document.getElementById("educationalStage");

    // فتح وإغلاق القائمة عند النقر على العنوان
    selectWrapper.addEventListener("click", function () {
        selectOptions.classList.toggle("show");
    });

    // تحديث الاختيار عند النقر على عنصر من القائمة
    selectItems.forEach(item => {
        item.addEventListener("click", function (event) {
            event.stopPropagation(); // منع إغلاق القائمة قبل التحديث
            let selectedText = this.textContent.trim();
            let selectedValue = this.getAttribute("data-value");

            selectValue.textContent = selectedText; // تحديث عرض الاختيار
            hiddenInput.value = selectedValue; // تخزين القيمة في الإدخال المخفي
            selectOptions.classList.remove("show"); // إغلاق القائمة بعد الاختيار
        });
    });

    // إغلاق القائمة عند النقر خارجها
    document.addEventListener("click", function (event) {
        if (!selectWrapper.contains(event.target)) {
            selectOptions.classList.remove("show");
        }
    });
});
</script>

