const matrix = document.getElementById("matrix");
const dot = document.getElementById("dot");
const inputX = document.getElementById("matrix_x");
const inputY = document.getElementById("matrix_y");
const submitButton = document.getElementById("matrix_submit");

matrix.addEventListener("click", function (event) {
	const rect = matrix.getBoundingClientRect();

	const x = ((event.clientX - rect.left) / rect.width) * 100;
	const y = ((event.clientY - rect.top) / rect.height) * 100;

	dot.style.left = x + "%";
	dot.style.top = y + "%";
	dot.style.display = "block";

	inputX.value = Math.round(x);
	inputY.value = Math.round(y);

	submitButton.disabled = false;
});
