import Swal from 'sweetalert2';

$(document).on('click', '.delBookBtn', function(e){
    let book_id = $(this).data('id')
    console.log(book_id)
    e.preventDefault();
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
        }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "delete",
                url: `/admin/books/${book_id}`,
                success: function (response) {
                    Swal.fire({
                        title: "Deleted!",
                        text: "Your file has been deleted.",
                        icon: "success"
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr){
                    Swal.fire({
                        title: "Error",
                        text: "Something went wrong",
                        icon: "error",
                    });
                }
            });
        }
    });
});

$('#addBookForm').submit(function (e) { 
    e.preventDefault();
    Swal.fire({
        title: 'Add this book',
        text: 'Do you want to add this book?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '',
        confirmButtonText: 'Yes, Add it'
    }).then((result) => {
        if(result.isConfirmed){
            Swal.fire({
                title: `Success`,
                text: `Book added succesfully`,
                icon: `success`,
                confirmButtonText: 'OK',
            }).then(()=> {
                this.submit();
            })
        }
    });
});

$('#updateBookForm').submit(function (e) { 
    e.preventDefault();

    Swal.fire({
        title: 'Update this book',
        text: 'Are you sure you want to update this book?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#14B8A6', // teal
        cancelButtonColor: '#d33',      // red
        confirmButtonText: 'Yes, Update it'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Success',
                text: 'Book updated successfully!',
                icon: 'success',
                confirmButtonColor: '#14B8A6',
                confirmButtonText: 'OK'
            }).then(() => {
                this.submit();
            });
        }
    });
});

//start
$(document).on('click', '.rentBookBtn', function(e) {
    let bookId = $(this).data('id');

    Swal.fire({
        title: 'Confirm Book Rent',
        text: 'Are you sure you want to rent this book? You will have 7 days to return it.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#14B8A6', // teal
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, rent it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "POST",
                url: `/member/home/rent/${bookId}`,
                success: function(response) {
                    Swal.fire({
                        title: 'Book Rented!',
                        text: 'You have successfully rented the book. Check "My Books" for details.',
                        icon: 'success',
                        confirmButtonColor: '#14B8A6'
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(response) {
                    Swal.fire({
                        title: 'Error',
                        text: 'An error occurred while renting the book. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }
    });
});


$(document).on('click', '.approveRentBtn', function(e) {
    let rentId = $(this).data('id');

    Swal.fire({
        title: 'Approve Rent Request',
        text: 'Are you sure you want to approve this book rental request? The user will be notified.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#14B8A6', // teal
        cancelButtonColor: '#d33',      // red
        confirmButtonText: 'Yes, approve',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'POST',
                url: `/admin/members/approve/${rentId}`,
                success: function(response) {
                    Swal.fire({
                        title: 'Request Approved!',
                        text: 'The book rental request has been approved successfully.',
                        icon: 'success',
                        confirmButtonColor: '#14B8A6'
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Error',
                        text: 'There was an error approving the request. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }
    });
});


$(document).on('click', '.declineRentBtn', function(e) {
    let rentId = $(this).data('id');

    Swal.fire({
        title: 'Decline Rent Request',
        text: 'Are you sure you want to decline this book rental request? The user will be notified.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',       // red
        cancelButtonColor: '#14B8A6',     // teal
        confirmButtonText: 'Yes, decline',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'POST',
                url: `/admin/members/decline/${rentId}`,
                success: function(response) {
                    Swal.fire({
                        title: 'Request Declined',
                        text: 'The book rental request has been declined successfully.',
                        icon: 'success',
                        confirmButtonColor: '#14B8A6'
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Error',
                        text: 'There was an error declining the request. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }
    });
});

$(document).on('click', '.cancelRentBookBtn', function(e) {
    e.preventDefault();
    let rentId = $(this).data('id');

    Swal.fire({
        title: 'Cancel Rent Request',
        text: 'Are you sure you want to cancel your book rental request? This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',       // red for cancel
        cancelButtonColor: '#14B8A6',     // teal for canceling the modal
        confirmButtonText: 'Yes, cancel',
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'DELETE',
                url: `/member/home/cancel/${rentId}`,
                success: function(response) {
                    Swal.fire({
                        title: 'Request Cancelled',
                        text: 'Your book rental request has been cancelled successfully.',
                        icon: 'success',
                        confirmButtonColor: '#14B8A6'
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Error',
                        text: 'There was an error cancelling your request. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }
    });
});


$(document).on('click', '.returnBookBtn', function(e) {
    e.preventDefault();

    let rentId = $(this).data('id');

    Swal.fire({
        title: 'Return Book',
        text: 'Are you sure you want to return this book? Your request will be sent to the administrator for approval.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#14B8A6',  // teal for confirm
        cancelButtonColor: '#d33',       // red for cancel
        confirmButtonText: 'Yes, return',
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'POST',
                url: `/member/home/return_request/${rentId}`,
                success: function(response) {
                    Swal.fire({
                        title: 'Request Sent',
                        text: 'Your return request has been submitted successfully. Please wait for administrator confirmation.',
                        icon: 'success',
                        confirmButtonColor: '#14B8A6'
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Error',
                        text: 'There was an error sending your return request. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }
    });
});


$(document).on('click', '.returnRentBtn', function(e) {
    e.preventDefault();

    let rentId = $(this).data('id');

    Swal.fire({
        title: 'Confirm Return',
        text: 'Are you sure you want to mark this book as returned?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#14B8A6', // teal for confirm
        cancelButtonColor: '#d33',      // red for cancel
        confirmButtonText: 'Yes, returned',
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'POST',
                url: `/admin/members/return/${rentId}`,
                success: function(response) {
                    Swal.fire({
                        title: 'Book Returned',
                        text: 'The book has been successfully marked as returned.',
                        icon: 'success',
                        confirmButtonColor: '#14B8A6'
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Error',
                        text: 'There was an error marking the book as returned. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }
    });
});


$(document).on('click', '.rateBtn', function(e) {
    e.preventDefault();

    let bookId = $(this).data('id');

    Swal.fire({
        title: 'Recommend this book?',
        text: 'Would you recommend this book to others?',
        icon: 'question',
        showDenyButton: true,
        showCloseButton: true,
        confirmButtonText: '<i class="fa fa-thumbs-up"></i> Yes',
        denyButtonText: '<i class="fa fa-thumbs-down"></i> No',
        confirmButtonColor: '#14B8A6', // teal
        denyButtonColor: '#EF4444',    // red
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/member/like/${bookId}`,
                type: 'POST',
                success: function(response) {
                    Swal.fire({
                        title: 'Liked!',
                        text: 'Thank you for recommending this book.',
                        icon: 'success',
                        confirmButtonColor: '#14B8A6'
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Could not process your recommendation. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        } else if (result.isDenied) {
            $.ajax({
                url: `/member/dislike/${bookId}`,
                type: 'POST',
                success: function(response) {
                    Swal.fire({
                        title: 'Not Recommended',
                        text: 'Thank you for your feedback.',
                        icon: 'success',
                        confirmButtonColor: '#14B8A6'
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        title: 'Error',
                        text: 'Could not process your feedback. Please try again.',
                        icon: 'error',
                        confirmButtonColor: '#d33'
                    });
                }
            });
        }
    });
});



$('#authorSelect').on('change', function() {
  if ($(this).val() === 'add_new') {
    Swal.fire({
      title: 'Add New Author',
      input: 'text',
      inputPlaceholder: 'Enter author name',
      showCancelButton: true,
      confirmButtonText: 'Save',
      preConfirm: (name) => {
        if (!name) {
          Swal.showValidationMessage('Please enter a name');
        }
        return name;
      }
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: `/admin/books/author/store`,
          type: "POST",
          data: {
            name: result.value
          },
          success: function(response) {
            Swal.fire('Added!', 'Author added successfully.', 'success');

            // Add the new category to the select
            $('#authorSelect').prepend(
              `<option value="${response.author.id}" selected>${response.author.name}</option>`
            );
          },
          error: function() {
            Swal.fire('Error', 'Failed to add author.', 'error');
          }
        });
      }
    });
  }
});

$('#categorySelect').on('change', function() {
  if ($(this).val() === 'add_new') {
    Swal.fire({
      title: 'Add New Category',
      input: 'text',
      inputPlaceholder: 'Enter category name',
      showCancelButton: true,
      confirmButtonText: 'Save',
      preConfirm: (name) => {
        if (!name) {
          Swal.showValidationMessage('Please enter a name');
        }
        return name;
      }
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: `/admin/books/category/store`,
          type: "POST",
          data: {
            name: result.value
          },
          success: function(response) {
            Swal.fire('Added!', 'Category added successfully.', 'success');

            // Add the new category to the select
            $('#categorySelect').prepend(
              `<option value="${response.category.id}" selected>${response.category.name}</option>`
            );
          },
          error: function() {
            Swal.fire('Error', 'Failed to add category.', 'error');
          }
        });
      }
    });
  }
});

$(document).on('click', '.view-book-btn', function () {
    let bookId = $(this).data('id');
    let baseUrl = $(this).data('url');
    let url = baseUrl.replace(':id', bookId);

    $.ajax({
        url: url,
        type: 'GET',
        success: function (book) {
            Swal.fire({
                title: '',
                html: `
                    <div style="display: flex; gap: 20px; align-items: flex-start; text-align: left; max-width: 700px; margin: auto;">
                        <!-- Left: Book Cover -->
                        <div style="flex: 1; display: flex; justify-content: center;">
                            <img src="${book.book_cover ? '/' + book.book_cover : '/images/no-cover.png'}" 
                                 alt="${book.title}" 
                                 style="width: 220px; height: 320px; object-fit: cover; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                        </div>

                        <!-- Right: Book Info -->
                        <div style="flex: 2;">
                            <h2 style="font-size: 22px; font-weight: 600; text-transform: capitalize; margin-bottom: 10px; color: #0f172a;">
                                ${book.title}
                            </h2>

                            <p style="margin-bottom: 6px;"><b>Author:</b> ${book.author?.name ?? 'Unknown'}</p>
                            <p style="margin-bottom: 6px;"><b>ISBN:</b> ${book.isbn ?? 'N/A'}</p>
                            <p style="margin-bottom: 6px;"><b>Genre:</b> ${book.category?.name ?? 'Uncategorized'}</p>
                            <p style="margin-bottom: 6px;"><b>Copies:</b> ${book.copies ?? 0}</p>

                            <hr style="margin: 10px 0;">

                            <p style="text-align: justify; font-size: 14px; color: #334155;">
                                ${book.description ?? 'No description available.'}
                            </p>
                        </div>
                    </div>
                `,
                showConfirmButton: false,
                showCloseButton: true,
                width: 800,
                background: '#fff',
                customClass: {
                    popup: 'rounded-xl shadow-lg',
                },
            });
        },
        error: function (xhr) {
            console.error(xhr);
            Swal.fire('Error', 'Could not fetch book details.', 'error');
        }
    });
});








