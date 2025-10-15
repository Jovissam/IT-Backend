const btn = document.querySelector("#btn");
const lists = document.querySelector("#lists");
const alert = document.querySelector("#alert");
const loader = document.querySelector("#loader");

btn.addEventListener("click", async function () {
  fetchStudent();
});
async function fetchStudent() {
  lists.innerHTML = "";
  loader.classList.remove("d-none");
  const result = await fetch("studentApi.php", { method: "POST" }).then(
    (result) => result.json()
  );

  result.data.forEach((student) => {
    lists.innerHTML += `<li>${student}</li>`;
  });
  loader.classList.add("d-none");
}
const login = document.querySelector("#login");
login.addEventListener("submit", async function (e) {
  e.preventDefault();
  // console.log(e);
  const username = e.target[0].value;
  const password = e.target[1].value;

  const form = new FormData();

  form.append("username", username);
  form.append("password", password);

  const result = await fetch("secondApi.php", {
    method: "POST",
    body: form,
  }).then((data) => data.json());
  console.log(result);
  fetchStudent();
  alert.innerHTML = result.status;
  alert.classList.remove("d-none");
});
