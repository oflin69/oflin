async function searchCity() {
  const city = document.getElementById("cityInput").value.trim();
  if (!city) {
    alert("لطفاً نام شهر را وارد کنید.");
    return;
  }

  document.getElementById("result").innerText = "در حال دریافت اطلاعات...";

  try {
    const response = await fetch(`https://weather-ai-backend.vercel.app/api?city=${encodeURIComponent(city)}`);

    if (!response.ok) throw new Error("خطا در دریافت اطلاعات");

    const text = await response.text();
    document.getElementById("result").innerText = text;
  } catch (e) {
    document.getElementById("result").innerText = "خطا: " + e.message;
  }
}