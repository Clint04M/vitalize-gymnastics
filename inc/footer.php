    </div> 
    <script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".toggle-sessions").forEach(btn => {
        btn.addEventListener("click", function() {
            let targetId = this.getAttribute("data-target");
            let target = document.getElementById(targetId);

            if (target.style.display === "none" || target.style.display === "") {
                target.style.display = "flex"; // show as flex row
                this.textContent = "Hide Sessions";
            } else {
                target.style.display = "none";
                this.textContent = "View Sessions";
            }
        });
    });
});
</script>

</body>
</html>