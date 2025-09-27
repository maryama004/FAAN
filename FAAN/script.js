document.addEventListener("DOMContentLoaded", () => {
  // Navbar scroll effect
  const navbar = document.getElementById("navbar")

  window.addEventListener("scroll", () => {
    if (window.scrollY > 50) {
      navbar.classList.add("scrolled")
    } else {
      navbar.classList.remove("scrolled")
    }
  })

  // Notification button click
  const notificationBtn = document.getElementById("notificationBtn")
  notificationBtn.addEventListener("click", () => {
    alert("No new notifications")
  })

  // Action cards click handlers
  const actionCards = document.querySelectorAll(".action-card")
  actionCards.forEach((card) => {
    card.addEventListener("click", () => {
      const title = card.querySelector(".action-title").textContent
      alert(`Opening ${title}...`)
    })
  })

  // Animate elements on scroll
  const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = "1"
        entry.target.style.transform = "translateY(0)"
      }
    })
  }, observerOptions)

  // Observe all animated elements
  const animatedElements = document.querySelectorAll(".animate-fade-in-up, .animate-slide-in-right")
  animatedElements.forEach((el) => {
    el.style.opacity = "0"
    el.style.transform = "translateY(30px)"
    observer.observe(el)
  })

  // Update stats with animation
  const statValues = document.querySelectorAll(".stat-value")
  statValues.forEach((stat) => {
    const finalValue = stat.textContent
    const isPercentage = finalValue.includes("%")
    const numericValue = Number.parseInt(finalValue.replace(/[^\d]/g, ""))

    let currentValue = 0
    const increment = numericValue / 50

    const updateStat = () => {
      currentValue += increment
      if (currentValue >= numericValue) {
        stat.textContent = finalValue
      } else {
        stat.textContent = Math.floor(currentValue) + (isPercentage ? "%" : "")
        requestAnimationFrame(updateStat)
      }
    }

    // Start animation when element is visible
    const statObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          updateStat()
          statObserver.unobserve(entry.target)
        }
      })
    })

    statObserver.observe(stat)
  })
})

// Logout function
function logout() {
  if (confirm("Are you sure you want to logout?")) {
    window.location.href = "login.html"
  }
}

// Add floating animation to plane icons
document.addEventListener("DOMContentLoaded", () => {
  const planeIcons = document.querySelectorAll(".plane-icon")
  planeIcons.forEach((icon) => {
    icon.style.animation = "float 3s ease-in-out infinite"
  })
})
