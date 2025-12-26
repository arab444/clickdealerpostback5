// Country code to flag emoji mapping
const countryFlags = {
  ID: "🇮🇩",
  US: "🇺🇸",
  GB: "🇬🇧",
  AU: "🇦🇺",
  CA: "🇨🇦",
  DE: "🇩🇪",
  FR: "🇫🇷",
  IT: "🇮🇹",
  ES: "🇪🇸",
  BR: "🇧🇷",
  MX: "🇲🇽",
  AR: "🇦🇷",
  CL: "🇨🇱",
  CO: "🇨🇴",
  PE: "🇵🇪",
  JP: "🇯🇵",
  KR: "🇰🇷",
  CN: "🇨🇳",
  IN: "🇮🇳",
  TH: "🇹🇭",
  VN: "🇻🇳",
  PH: "🇵🇭",
  MY: "🇲🇾",
  SG: "🇸🇬",
  NZ: "🇳🇿",
  ZA: "🇿🇦",
  NG: "🇳🇬",
  EG: "🇪🇬",
  KE: "🇰🇪",
  GH: "🇬🇭",
  RU: "🇷🇺",
  UA: "🇺🇦",
  PL: "🇵🇱",
  NL: "🇳🇱",
  BE: "🇧🇪",
  SE: "🇸🇪",
  NO: "🇳🇴",
  DK: "🇩🇰",
  FI: "🇫🇮",
  PT: "🇵🇹",
  GR: "🇬🇷",
  TR: "🇹🇷",
  SA: "🇸🇦",
  AE: "🇦🇪",
  IL: "🇮🇱",
}

let allData = []
let filteredData = []

// Initialize
document.addEventListener("DOMContentLoaded", () => {
  // Set default dates (last 7 days)
  const endDate = new Date()
  const startDate = new Date()
  startDate.setDate(startDate.getDate() - 7)

  document.getElementById("startDate").valueAsDate = startDate
  document.getElementById("endDate").valueAsDate = endDate

  // Update postback URL with actual domain
  updatePostbackUrl()

  // Load initial data
  loadData()

  checkAPIStatus()

  // Auto refresh every 30 seconds
  setInterval(loadData, 30000)
})

function updatePostbackUrl() {
  const domain =
    window.location.hostname === "localhost" || window.location.hostname === "127.0.0.1"
      ? window.location.origin
      : "https://yourdomain.com"

  const url = `${domain}/postback.php?type={type}&country={country}&click_id={click_id}&campaign_id={campaign_id}&revenue={revenue}&ip={ip}`
  document.getElementById("postbackUrl").textContent = url
}

function loadData() {
  fetch("get_data.php")
    .then((response) => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`)
      }
      return response.text()
    })
    .then((text) => {
      try {
        const data = JSON.parse(text)
        allData = data
        applyFilters()
      } catch (error) {
        console.error("JSON Parse Error:", error)
        console.error("Response text:", text.substring(0, 500))
        document.getElementById("tableBody").innerHTML =
          '<tr><td colspan="8" class="no-data">Error: Invalid JSON response from server. Check browser console for details.</td></tr>'
      }
    })
    .catch((error) => {
      console.error("Error loading data:", error)
      document.getElementById("tableBody").innerHTML =
        '<tr><td colspan="8" class="no-data">Error memuat data. Pastikan server PHP berjalan.</td></tr>'
    })
}

function applyFilters() {
  const startDate = document.getElementById("startDate").value
  const endDate = document.getElementById("endDate").value
  const typeFilter = document.getElementById("typeFilter").value
  const sourceFilter = document.getElementById("sourceFilter").value

  filteredData = allData.filter((item) => {
    const itemDate = item.timestamp.split(" ")[0]

    const dateMatch = (!startDate || itemDate >= startDate) && (!endDate || itemDate <= endDate)
    const typeMatch = typeFilter === "all" || item.type === typeFilter
    const sourceMatch = sourceFilter === "all" || item.source === sourceFilter

    return dateMatch && typeMatch && sourceMatch
  })

  updateStats()
  renderTable()
}

function resetFilters() {
  const endDate = new Date()
  const startDate = new Date()
  startDate.setDate(startDate.getDate() - 7)

  document.getElementById("startDate").valueAsDate = startDate
  document.getElementById("endDate").valueAsDate = endDate
  document.getElementById("typeFilter").value = "all"
  document.getElementById("sourceFilter").value = "all"

  applyFilters()
}

function updateStats() {
  const clicks = filteredData.filter((item) => item.type === "click").length
  const leads = filteredData.filter((item) => item.type === "lead").length
  const revenue = filteredData.reduce((sum, item) => sum + Number.parseFloat(item.revenue || 0), 0)
  const conversionRate = clicks > 0 ? ((leads / clicks) * 100).toFixed(2) : 0

  document.getElementById("totalClicks").textContent = clicks
  document.getElementById("totalLeads").textContent = leads
  document.getElementById("totalRevenue").textContent = "$" + revenue.toFixed(2)
  document.getElementById("conversionRate").textContent = conversionRate + "%"
}

function renderTable() {
  const tbody = document.getElementById("tableBody")

  if (filteredData.length === 0) {
    tbody.innerHTML = '<tr><td colspan="8" class="no-data">Tidak ada data untuk ditampilkan</td></tr>'
    return
  }

  tbody.innerHTML = filteredData
    .map((item) => {
      const flag = countryFlags[item.country] || "🌍"
      const typeBadge = `<span class="type-badge type-${item.type}">${item.type.toUpperCase()}</span>`
      const revenue = item.revenue ? `<span class="revenue">$${Number.parseFloat(item.revenue).toFixed(2)}</span>` : "-"
      const sourceBadge =
        item.source === "api_sync"
          ? '<span class="source-badge source-api">API</span>'
          : '<span class="source-badge source-postback">Postback</span>'

      return `
            <tr>
                <td>${formatDateTime(item.timestamp)}</td>
                <td>${typeBadge}</td>
                <td><span class="country-flag">${flag}</span>${item.country}</td>
                <td>${item.click_id || "-"}</td>
                <td>${item.campaign_id || "-"}</td>
                <td>${revenue}</td>
                <td>${item.ip || "-"}</td>
                <td>${sourceBadge}</td>
            </tr>
        `
    })
    .join("")
}

function formatDateTime(timestamp) {
  const date = new Date(timestamp)
  const options = {
    year: "numeric",
    month: "short",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  }
  return date.toLocaleDateString("id-ID", options)
}

function copyPostbackUrl() {
  const urlText = document.getElementById("postbackUrl").textContent
  navigator.clipboard
    .writeText(urlText)
    .then(() => {
      alert("✅ Postback URL berhasil dicopy!")
    })
    .catch((err) => {
      console.error("Error copying:", err)
    })
}

function exportToCSV() {
  if (filteredData.length === 0) {
    alert("Tidak ada data untuk diekspor")
    return
  }

  const headers = ["Timestamp", "Type", "Country", "Click ID", "Campaign ID", "Revenue", "IP Address", "Source"]
  const csvContent = [
    headers.join(","),
    ...filteredData.map((item) =>
      [
        item.timestamp,
        item.type,
        item.country,
        item.click_id || "",
        item.campaign_id || "",
        item.revenue || "0",
        item.ip || "",
        item.source || "",
      ].join(","),
    ),
  ].join("\n")

  const blob = new Blob([csvContent], { type: "text/csv" })
  const url = window.URL.createObjectURL(blob)
  const a = document.createElement("a")
  a.href = url
  a.download = `clickdealer_report_${new Date().toISOString().split("T")[0]}.csv`
  document.body.appendChild(a)
  a.click()
  document.body.removeChild(a)
  window.URL.revokeObjectURL(url)
}

function checkAPIStatus() {
  fetch(
    "api-sync.php?action=statistics&start_date=" +
      new Date().toISOString().split("T")[0] +
      "&end_date=" +
      new Date().toISOString().split("T")[0],
  )
    .then((response) => {
      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`)
      }
      return response.text()
    })
    .then((text) => {
      try {
        const data = JSON.parse(text)
        const statusEl = document.getElementById("apiStatus")
        if (data.success) {
          statusEl.innerHTML = '<span style="color: #28a745;">● API Connected</span>'
        } else {
          statusEl.innerHTML = '<span style="color: #dc3545;">● API Not Configured</span>'
        }
      } catch (error) {
        console.error("API Status JSON Parse Error:", error)
        console.error("Response:", text.substring(0, 200))
        document.getElementById("apiStatus").innerHTML = '<span style="color: #ffc107;">● API Error</span>'
      }
    })
    .catch((error) => {
      console.error("API Status Error:", error)
      document.getElementById("apiStatus").innerHTML = '<span style="color: #ffc107;">● API Status Unknown</span>'
    })
}

function syncFromAPI() {
  const startDate =
    document.getElementById("startDate").value ||
    new Date(Date.now() - 7 * 24 * 60 * 60 * 1000).toISOString().split("T")[0]
  const endDate = document.getElementById("endDate").value || new Date().toISOString().split("T")[0]

  const statusEl = document.getElementById("apiStatus")
  statusEl.innerHTML = '<span style="color: #007bff;">⏳ Syncing...</span>'

  fetch(`api-sync.php?action=sync&start_date=${startDate}&end_date=${endDate}`)
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        statusEl.innerHTML = `<span style="color: #28a745;">✓ Synced ${data.synced} conversions</span>`
        loadData()
        setTimeout(() => checkAPIStatus(), 3000)
      } else {
        statusEl.innerHTML = `<span style="color: #dc3545;">✗ ${data.error}</span>`
        alert("Sync failed: " + data.error)
      }
    })
    .catch((error) => {
      statusEl.innerHTML = '<span style="color: #dc3545;">✗ Sync failed</span>'
      alert("Error syncing data: " + error.message)
    })
}

function showAPIStats() {
  const modal = document.getElementById("apiModal")
  const content = document.getElementById("apiStatsContent")

  modal.style.display = "block"
  content.innerHTML = "Loading statistics..."

  const startDate =
    document.getElementById("startDate").value ||
    new Date(Date.now() - 7 * 24 * 60 * 60 * 1000).toISOString().split("T")[0]
  const endDate = document.getElementById("endDate").value || new Date().toISOString().split("T")[0]

  fetch(`api-sync.php?action=statistics&start_date=${startDate}&end_date=${endDate}`)
    .then((response) => {
      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`)
      }
      return response.text()
    })
    .then((text) => {
      try {
        const data = JSON.parse(text)
        if (data.success && data.data) {
          const stats = data.data.statistics || {}
          content.innerHTML = `
          <div class="api-stats-grid">
            <div class="api-stat-item">
              <h3>Clicks</h3>
              <p class="api-stat-value">${stats.clicks || 0}</p>
            </div>
            <div class="api-stat-item">
              <h3>Conversions</h3>
              <p class="api-stat-value">${stats.conversions || 0}</p>
            </div>
            <div class="api-stat-item">
              <h3>Revenue</h3>
              <p class="api-stat-value">$${(stats.revenue || 0).toFixed(2)}</p>
            </div>
            <div class="api-stat-item">
              <h3>CR</h3>
              <p class="api-stat-value">${stats.conversion_rate || 0}%</p>
            </div>
          </div>
          <p style="margin-top: 20px; color: #666; text-align: center;">Data from ClickDealer API for ${startDate} to ${endDate}</p>
        `
        } else {
          content.innerHTML = `<p style="color: #dc3545;">Error: ${data.error || "Unable to fetch statistics"}</p>`
        }
      } catch (error) {
        console.error("API Stats JSON Parse Error:", error)
        console.error("Response:", text.substring(0, 500))
        content.innerHTML = `<p style="color: #dc3545;">Error parsing response. API may not be configured. <br><small>${error.message}</small></p>`
      }
    })
    .catch((error) => {
      console.error("API Stats Error:", error)
      content.innerHTML = `<p style="color: #dc3545;">Error loading statistics: ${error.message}</p>`
    })
}

function closeAPIModal() {
  document.getElementById("apiModal").style.display = "none"
}

function openAPIConfig() {
  window.location.href = "api-config.html"
}

// Close modal on outside click
window.onclick = (event) => {
  const modal = document.getElementById("apiModal")
  if (event.target === modal) {
    modal.style.display = "none"
  }
}
