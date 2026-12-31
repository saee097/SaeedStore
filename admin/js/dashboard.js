/* globals Chart:false, feather:false */
(function () {
  'use strict'

  if (window.feather) window.feather.replace()

  var modalTrigger = null
  $(document).on('click', '[data-admin-modal-target]', function (event) {
    event.preventDefault()
    var target = this.getAttribute('data-admin-modal-target')
    var $modal = target && /^#[A-Za-z][\w-]*$/.test(target) ? $(target) : $()
    if (!$modal.length) return
    modalTrigger = this
    if ($.fn.modal) {
      $modal.modal('show')
    } else {
      $modal.addClass('show').css('display', 'block').attr({'aria-hidden': 'false', 'aria-modal': 'true'})
      $('body').addClass('modal-open')
      if (!$('.admin-modal-fallback-backdrop').length) $('<div class="modal-backdrop fade show admin-modal-fallback-backdrop"></div>').appendTo('body')
      $modal.find('input:not([type="hidden"]), select, textarea, button').filter(':visible').first().trigger('focus')
    }
  })

  $(document).on('click', '.admin-modal-fallback-backdrop, [data-dismiss="modal"]', function (event) {
    if ($.fn.modal || (event.target !== this && !$(event.target).closest('[data-dismiss="modal"]').length)) return
    var $modal = $(this).closest('.modal')
    if (!$modal.length) $modal = $('.modal.show').last()
    $modal.removeClass('show').css('display', 'none').attr({'aria-hidden': 'true', 'aria-modal': 'false'})
    $('.admin-modal-fallback-backdrop').remove()
    $('body').removeClass('modal-open')
    if (modalTrigger) modalTrigger.focus()
  })

  $(document).on('keydown', function (event) {
    if (event.key !== 'Escape' || $.fn.modal) return
    var $modal = $('.modal.show').last()
    if (!$modal.length) return
    $modal.removeClass('show').css('display', 'none').attr({'aria-hidden': 'true', 'aria-modal': 'false'})
    $('.admin-modal-fallback-backdrop').remove()
    $('body').removeClass('modal-open')
    if (modalTrigger) modalTrigger.focus()
  })

  if (!window.Chart || !window.adminDashboardData) return

  var palette = ['#344f3b', '#77906f', '#d49a65', '#87a8a0', '#c77958', '#9a9a76']
  var orderCanvas = document.getElementById('orderStatusChart')
  var inventoryCanvas = document.getElementById('inventoryChart')
  var orders = window.adminDashboardData.orderStatuses || { labels: [], values: [] }
  var inventory = window.adminDashboardData.stockByCategory || { labels: [], values: [] }

  if (orderCanvas && orders.labels.length) {
    new Chart(orderCanvas.getContext('2d'), {
      type: 'doughnut',
      data: { labels: orders.labels, datasets: [{ data: orders.values, backgroundColor: palette, borderWidth: 0, hoverBorderWidth: 2, hoverBorderColor: '#fff' }] },
      options: { cutoutPercentage: 68, responsive: true, maintainAspectRatio: false, legend: { position: 'right', labels: { boxWidth: 10, fontColor: '#687166', padding: 16, fontSize: 11 } }, tooltips: { backgroundColor: '#263d2c', xPadding: 12, yPadding: 10 } }
    })
  } else if (orderCanvas) {
    orderCanvas.hidden = true
  }

  if (inventoryCanvas && inventory.labels.length) {
    new Chart(inventoryCanvas.getContext('2d'), {
      type: 'bar',
      data: { labels: inventory.labels, datasets: [{ label: 'Units in stock', data: inventory.values, backgroundColor: '#789173', borderRadius: 5, maxBarThickness: 30 }] },
      options: { responsive: true, maintainAspectRatio: false, legend: { display: false }, scales: { yAxes: [{ ticks: { beginAtZero: true, precision: 0, fontColor: '#858d82', fontSize: 10 }, gridLines: { color: '#edf0ea', drawBorder: false } }], xAxes: [{ ticks: { fontColor: '#687166', fontSize: 10 }, gridLines: { display: false } }] }, tooltips: { backgroundColor: '#263d2c', xPadding: 12, yPadding: 10 } }
    })
  } else if (inventoryCanvas) {
    inventoryCanvas.hidden = true
  }
}())
