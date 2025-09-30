
const container = document.getElementById('container');
const containerall = document.getElementById('containerall');

function createmoney() {
  const money = document.createElement('div');
  money.classList.add('money');
  
  // Vị trí và tốc độ rơi ngẫu nhiên
  const size = Math.random() * 20 + 10; // Kích thước ngẫu nhiên
  const left = Math.random() * 100; // Vị trí ngang
  const duration = Math.random() * 6 + 2; // Tốc độ rơi
  
  money.style.width = `${size}px`;
  money.style.height = `${size}px`;
  money.style.left = `${left}vw`;
  money.style.animationDuration = `${duration}s`;
  
  container.appendChild(money);

  // Xóa hình sau khi rơi xong
  setTimeout(() => {
    money.remove();
  }, duration * 1000);
}

// Sinh nhiều tiền theo thời gian
setInterval(createmoney, 300); // Tạo 1 hình mỗi 300ms

function createFlower() {
  const flower = document.createElement('div');

  // Chọn ngẫu nhiên loại hoa
  const type = Math.random() > 0.5 ? 'hoamai' : 'hoadao'; // Ngẫu nhiên hoamai hoặc hoadao
  flower.classList.add('flower', type);
  
  // Vị trí và tốc độ rơi ngẫu nhiên
  const size = Math.random() * 20 + 10; // Kích thước ngẫu nhiên
  const left = Math.random() * 100; // Vị trí ngang
  const duration = Math.random() * 6 + 2; // Tốc độ rơi
  
  flower.style.width = `${size}px`;
  flower.style.height = `${size}px`;
  flower.style.left = `${left}vw`;
  flower.style.animationDuration = `${duration}s`;

  containerall.appendChild(flower);

  // Xóa hoa sau khi rơi xong
  setTimeout(() => {
    flower.remove();
  }, duration * 1000);
}

// Sinh nhiều hoa theo thời gian
setInterval(createFlower, 250); 