// JQUERY
import jQuery from "jquery";
import SlimSelect from 'slim-select'
import 'slim-select/styles' // css


window.$ = jQuery;

const modalForm = $('#default-modal-form');
const alertCard = $(".alert-card");
const deleteModal = $("#delete-modal");
const $title = $("#modal-title");
const $form = $("#user-form");
const $password = $("#field-password");
const $passwordLabel = $("#password-label");


const updateUrl = modalForm.data("update-url");

let formDelete = null;

function openModal(modal) {
    modal.removeClass('hidden').addClass('flex').attr('aria-hidden', false);
    $('body').addClass('overflow-hidden');
}

function closeModal(modal) {
    modal.removeClass('flex').addClass('hidden').attr('aria-hidden', true);
    $('body').removeClass('overflow-hidden');
}


$("#add-employee-btn").on('click', function () {
    $('#field-method').prop('disabled', true);
    openModal(modalForm);
});

$("#add-customer-btn").on('click', function () {
    $("#field-method").prop('disabled', true);
    openModal(modalForm)
});

$(".btn-delete").on('click', function (ev) {
    ev.preventDefault();
    formDelete = this.closest('form');
    $("#delete-name").text(this.dataset.name || '');
    openModal(deleteModal);
});

$("#confirm-delete").on('click', function () {
    formDelete.requestSubmit();
});

$(".js-close-modal").on('click', function () {
    closeModal(modalForm);
})

$(".js-close-delete").on('click', function () {
    closeModal(deleteModal)
});

// Edit modal
$(document).on('click', '.btn-edit', function () {
    const data = $(this).data();

    $title.text("Edit employee");
    $("#button-save").text("Update");
    $form.attr('action', updateUrl.replace(':id', data.id));
    $('#field-method').val('PUT').prop('disabled', false);


    $('#field-name').val(data.name);
    $('#field-username').val(data.username);
    $('#field-email').val(data.email);
    $('#field-role').val(data.role);

    $password.val('').prop('required', false).addClass('hidden');
    $passwordLabel.addClass('hidden');

    openModal(modalForm);
});

$(document).on('click', '.btn-edit-lead', function () {

});


function setMenuOpen(menu, open) {
    menu.toggleClass('hidden', !open)
        .toggleClass('flex', open)
        .attr('aria-hidden', !open)

    menu.closest('td').find('.js-overflow-menu').attr('aria-expanded', open)
}

function closeAllMenu() {
    $('.js-menu-container').each(function () {
        setMenuOpen($(this), false);
    })
}

$(document).on('click', '.js-overflow-menu', function () {
    const menuTarget = $(this).closest('td').find('.js-menu-container');
    const isOpen = !menuTarget.hasClass('hidden');
    if (isOpen) {
        setMenuOpen(menuTarget, false);
        return;
    }
    closeAllMenu();
    setMenuOpen(menuTarget, true);
})



// Sidebar 
const $sidebar = $('#logo-sidebar');
const $sidebarToggle = $('#sidebar-toggle');
const $sidebarCollapse = $('#sidebar-collapse');
const sidebarBreakpoint = window.matchMedia('(min-width: 640px)');

function setSidebar(open) {
    $sidebar
        .toggleClass('is-open', open)
        .toggleClass('is-collapsed', !open);

    $('body').toggleClass('sidebar-collapsed', !open);

    $sidebarToggle.attr('aria-expanded', open);
    $sidebarCollapse.attr('aria-expanded', open);
}

function toggleSidebar() {
    setSidebar($sidebar.hasClass('is-collapsed'));
}

$sidebarToggle.on('click', toggleSidebar);
$sidebarCollapse.on('click', toggleSidebar);

sidebarBreakpoint.addEventListener('change', function (event) {
    setSidebar(event.matches);
});

// Keydown esc untuk menutup sidebar
$(document).on('keydown', function (event) {
    if (event.key === 'Escape' && !sidebarBreakpoint.matches) {
        setSidebar(false);
    }
});

setSidebar(false);



// SlimSelect
const customerSelect = document.querySelector("#customer-id");
const companyField = document.querySelector("#company_name");
const emailField = document.querySelector("#email");
const phoneField = document.querySelector("#phone");


if (customerSelect) {
    const searchUrl = customerSelect.dataset.searchUrl;
    new SlimSelect({
        select: customerSelect,
        settings: {
            placeholderText: "Select Customer...",
            searchPlaceholder: "Enter customer name",
            searchingText: 'Searching for customer...',
            searchText: 'Customer Not found',
            allowDeselect: true
        },
        events: {
            search: async (searchValue) => {
                const term = searchValue.trim();
                if (term.length < 2) {
                    return [];
                }

                try {
                    const res = await fetch(`${searchUrl}?term=${encodeURIComponent(term)}`, {
                        headers: { Accept: 'application/json' }
                    });

                    if (!res.ok) {
                        return [];
                    }

                    const data = await res.json();
                    return (data.results ?? []).map((item) => ({
                        text: item.customer_name,
                        value: String(item.id),
                        data: {
                            company_name: item.company_name,
                            customer_email: item.customer_email,
                            phone: item.phone
                        }
                    }));
                } catch (error) {
                    console.error('Gagal Mencari Customer:', error);
                    return [];
                }
            },

            afterChange: (newValue) => {
                const customerData = newValue[0]?.data;
                companyField.value = customerData?.company_name ?? '';
                emailField.value = customerData?.customer_email ?? '';
                phoneField.value = customerData?.phone ?? '';
            }
        }
    })
}

const userSelect = document.querySelector("#assigned_to");
if (userSelect) {
    const searchUrl = userSelect.dataset.searchUrl;
    new SlimSelect({
        select: userSelect,
        settings: {
            placeholderText: "Assign responsible person",
            searchPlaceholder: "Enter responsible person name",
            searchingText: "Searching for responsible person...",
            searchText: "User Not Found",
            allowDeselect: true
        },
        events: {
            search: async (searchValue) => {
                const query = searchValue.trim();
                if (query.length < 2) {
                    return [];
                }

                try {
                    const res = await fetch(`${searchUrl}?query=${encodeURIComponent(query)}`, {
                        headers: { Accept: 'application/json' }
                    });

                    if (!res.ok) {
                        return [];
                    }

                    const data = await res.json();
                    return (data.results ?? []).map((item) => ({
                        text: item.name,
                        value: String(item.id)
                    }));
                } catch (error) {
                    console.error('User Not Found:', error);
                    return [];
                }
            },
        }
    });
}


setTimeout(() => {
    alertCard.fadeOut()
}, 3000);
