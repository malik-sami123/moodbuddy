// MoodBuddy JavaScript
class MoodBuddy {
    constructor() {
      this.selectedMood = null
      this.selectedGender = null
      this.init()
    }
  
    init() {
      this.setupEventListeners()
      this.hideRecommendations()
    }
  
    setupEventListeners() {
      // Mood selection
      const moodCards = document.querySelectorAll(".mood-card")
      moodCards.forEach((card) => {
        card.addEventListener("click", () => this.selectMood(card))
      })
  
      // Gender selection
      const genderCards = document.querySelectorAll(".gender-card")
      genderCards.forEach((card) => {
        card.addEventListener("click", () => this.selectGender(card))
      })
  
      // Navigation
      const navLinks = document.querySelectorAll(".nav-link")
      navLinks.forEach((link) => {
        link.addEventListener("click", (e) => this.handleNavigation(e, link))
      })
    }
  
    selectMood(selectedCard) {
      // Remove previous selection
      document.querySelectorAll(".mood-card").forEach((card) => {
        card.classList.remove("selected")
      })
  
      // Add selection to clicked card
      selectedCard.classList.add("selected")
      this.selectedMood = selectedCard.dataset.mood
  
      console.log("[v0] Selected mood:", this.selectedMood)
      this.checkAndLoadRecommendations()
    }
  
    selectGender(selectedCard) {
      // Remove previous selection
      document.querySelectorAll(".gender-card").forEach((card) => {
        card.classList.remove("selected")
      })
  
      // Add selection to clicked card
      selectedCard.classList.add("selected")
      this.selectedGender = selectedCard.dataset.gender
  
      console.log("[v0] Selected gender:", this.selectedGender)
      this.checkAndLoadRecommendations()
    }
  
    checkAndLoadRecommendations() {
      if (this.selectedMood && this.selectedGender) {
        this.showRecommendations()
        this.loadRecommendations()
      }
    }
  
    showRecommendations() {
      const recommendationsSection = document.getElementById("recommendations")
      recommendationsSection.style.display = "block"
      recommendationsSection.scrollIntoView({ behavior: "smooth" })
    }
  
    hideRecommendations() {
      const recommendationsSection = document.getElementById("recommendations")
      recommendationsSection.style.display = "none"
    }
  
    loadRecommendations() {
      console.log("[v0] Loading recommendations for:", this.selectedMood, this.selectedGender)
  
      // Show loading state
      this.showLoading()
  
      // Simulate API call delay
      setTimeout(() => {
        this.loadProducts()
        this.loadMusic()
        this.loadQuotes()
        this.loadMemes()
        this.loadGames()
      }, 1000)
    }
  
    showLoading() {
      const grids = ["products-grid", "music-grid", "quotes-grid", "memes-grid", "games-grid"]
      grids.forEach((gridId) => {
        const grid = document.getElementById(gridId)
        grid.innerHTML = '<div class="loading"><div class="loading-spinner"></div></div>'
      })
    }
  
    loadProducts() {
      const productsGrid = document.getElementById("products-grid")
      const products = this.getProductRecommendations()
  
      productsGrid.innerHTML = products
        .map(
          (product) => `
              <div class="recommendation-item">
                  <h5>${product.name}</h5>
                  <p>${product.description}</p>
                  <p><strong>Price: ${product.price}</strong></p>
              </div>
          `,
        )
        .join("")
    }
  
    loadMusic() {
      const musicGrid = document.getElementById("music-grid")
      const songs = this.getMusicRecommendations()
  
      musicGrid.innerHTML = songs
        .map(
          (song) => `
              <div class="recommendation-item">
                  <h5>${song.title}</h5>
                  <p>by ${song.artist}</p>
                  <p>${song.genre} • ${song.duration}</p>
              </div>
          `,
        )
        .join("")
    }
  
    loadQuotes() {
      const quotesGrid = document.getElementById("quotes-grid")
      const quotes = this.getQuoteRecommendations()
  
      quotesGrid.innerHTML = quotes
        .map(
          (quote) => `
              <div class="recommendation-item">
                  <p>"${quote.text}"</p>
                  <p><strong>- ${quote.author}</strong></p>
              </div>
          `,
        )
        .join("")
    }
  
    loadMemes() {
      const memesGrid = document.getElementById("memes-grid")
      const memes = this.getMemeRecommendations()
  
      memesGrid.innerHTML = memes
        .map(
          (meme) => `
              <div class="recommendation-item">
                  <h5>${meme.title}</h5>
                  <p>${meme.description}</p>
                  <p><em>${meme.category}</em></p>
              </div>
          `,
        )
        .join("")
    }
  
    loadGames() {
      const gamesGrid = document.getElementById("games-grid")
      const games = this.getGameRecommendations()
  
      gamesGrid.innerHTML = games
        .map(
          (game) => `
              <div class="recommendation-item">
                  <h5>${game.name}</h5>
                  <p>${game.description}</p>
                  <p><strong>Genre: ${game.genre}</strong></p>
              </div>
          `,
        )
        .join("")
    }
  
    // Sample data - you can replace these with PHP API calls
    getProductRecommendations() {
      const products = {
        happy: [
          { name: "Sunshine Vitamin D", description: "Boost your happy mood naturally", price: "$24.99" },
          { name: "Colorful Mood Ring", description: "Express your vibrant energy", price: "$15.99" },
          { name: "Happy Playlist Speaker", description: "Wireless speaker for your favorite tunes", price: "$89.99" },
        ],
        sad: [
          { name: "Comfort Tea Blend", description: "Soothing herbal tea for relaxation", price: "$18.99" },
          { name: "Cozy Blanket", description: "Soft and warm comfort blanket", price: "$45.99" },
          { name: "Aromatherapy Diffuser", description: "Essential oils for mood lifting", price: "$32.99" },
        ],
        excited: [
          { name: "Energy Boost Supplement", description: "Natural energy enhancer", price: "$29.99" },
          { name: "Adventure Journal", description: "Document your exciting moments", price: "$22.99" },
          { name: "Fitness Tracker", description: "Track your active lifestyle", price: "$129.99" },
        ],
      }
      return products[this.selectedMood] || products.happy
    }
  
    getMusicRecommendations() {
      const music = {
        happy: [
          { title: "Good Vibes Only", artist: "Sunny Day Band", genre: "Pop", duration: "3:45" },
          { title: "Dancing in the Light", artist: "Happy Feet", genre: "Dance", duration: "4:12" },
          { title: "Smile More", artist: "Positive Energy", genre: "Indie Pop", duration: "3:28" },
        ],
        sad: [
          { title: "Healing Rain", artist: "Calm Waters", genre: "Ambient", duration: "5:23" },
          { title: "Tomorrow's Hope", artist: "Gentle Soul", genre: "Acoustic", duration: "4:45" },
          { title: "Peaceful Mind", artist: "Serenity", genre: "Classical", duration: "6:12" },
        ],
        excited: [
          { title: "Pump It Up", artist: "High Energy", genre: "Electronic", duration: "3:55" },
          { title: "Adventure Awaits", artist: "Epic Journey", genre: "Rock", duration: "4:33" },
          { title: "Victory Dance", artist: "Champion", genre: "Hip Hop", duration: "3:41" },
        ],
      }
      return music[this.selectedMood] || music.happy
    }
  
    getQuoteRecommendations() {
      const quotes = {
        happy: [
          { text: "Happiness is not something ready made. It comes from your own actions.", author: "Dalai Lama" },
          { text: "The purpose of our lives is to be happy.", author: "Dalai Lama" },
          { text: "Happiness is a choice, not a result.", author: "Ralph Marston" },
        ],
        sad: [
          { text: "Every storm runs out of rain.", author: "Maya Angelou" },
          { text: "This too shall pass.", author: "Persian Proverb" },
          { text: "The wound is the place where the Light enters you.", author: "Rumi" },
        ],
        excited: [
          { text: "The future belongs to those who believe in the beauty of their dreams.", author: "Eleanor Roosevelt" },
          { text: "Life is either a daring adventure or nothing at all.", author: "Helen Keller" },
          { text: "Dream big and dare to fail.", author: "Norman Vaughan" },
        ],
      }
      return quotes[this.selectedMood] || quotes.happy
    }
  
    getMemeRecommendations() {
      const memes = {
        happy: [
          { title: "Dancing Cat", description: "When you finally finish all your tasks", category: "Wholesome" },
          { title: "Success Kid", description: "That feeling when everything goes right", category: "Victory" },
          { title: "Happy Dog", description: "Me when I see my favorite food", category: "Relatable" },
        ],
        sad: [
          { title: "Comfort Meme", description: "It's okay to not be okay sometimes", category: "Supportive" },
          { title: "Virtual Hug", description: "Sending you positive vibes", category: "Caring" },
          {
            title: "Tomorrow's Better",
            description: "Bad days don't last, but resilient people do",
            category: "Motivational",
          },
        ],
        excited: [
          { title: "Hype Train", description: "All aboard the excitement express!", category: "Energy" },
          { title: "Let's Go!", description: "When you're ready to conquer the world", category: "Motivation" },
          { title: "Party Time", description: "Time to celebrate life!", category: "Celebration" },
        ],
      }
      return memes[this.selectedMood] || memes.happy
    }
  
    getGameRecommendations() {
      const games = {
        happy: [
          { name: "Sunny Farm", description: "Build your dream farm in this cheerful game", genre: "Simulation" },
          { name: "Color Match", description: "Match colors and spread joy", genre: "Puzzle" },
          { name: "Happy Runner", description: "Run through colorful worlds", genre: "Endless Runner" },
        ],
        sad: [
          { name: "Peaceful Garden", description: "Tend to a calming virtual garden", genre: "Relaxation" },
          { name: "Meditation Quest", description: "Find inner peace through gameplay", genre: "Wellness" },
          { name: "Cozy Cabin", description: "Escape to a tranquil mountain retreat", genre: "Simulation" },
        ],
        excited: [
          { name: "Adrenaline Rush", description: "High-speed racing action", genre: "Racing" },
          { name: "Epic Adventure", description: "Embark on thrilling quests", genre: "RPG" },
          { name: "Power Jump", description: "Jump your way to victory", genre: "Platformer" },
        ],
      }
      return games[this.selectedMood] || games.happy
    }
  
    handleNavigation(e, link) {
      e.preventDefault()
  
      // Remove active class from all links
      document.querySelectorAll(".nav-link").forEach((navLink) => {
        navLink.classList.remove("active")
      })
  
      // Add active class to clicked link
      link.classList.add("active")
  
      // Handle navigation logic here
      const href = link.getAttribute("href")
      console.log("[v0] Navigating to:", href)
  
      // You can add more navigation logic here
      // For now, just scroll to top for home
      if (href === "#home") {
        window.scrollTo({ top: 0, behavior: "smooth" })
      }
    }
  }
  
  // Initialize the app when DOM is loaded
  document.addEventListener("DOMContentLoaded", () => {
    new MoodBuddy()
  })
  
  // Add some interactive effects
  document.addEventListener("mousemove", (e) => {
    const floatingEmojis = document.querySelectorAll(".emoji-float")
    floatingEmojis.forEach((emoji, index) => {
      const speed = (index + 1) * 0.0001
      const x = e.clientX * speed
      const y = e.clientY * speed
      emoji.style.transform = `translate(${x}px, ${y}px)`
    })
  })
  