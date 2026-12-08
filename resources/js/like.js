document.addEventListener('DOMContentLoaded', function () {
    const likeButton = document.getElementById('like-button');

    if (!likeButton) return;

    likeButton.addEventListener('click', function () {
        const blogId = likeButton.dataset.blogId;
        const isLiked = likeButton.dataset.liked === 'true';

        const url = isLiked
            ? `/blog/${blogId}/unlike`
            : `/blog/${blogId}/like`;

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('通信に失敗しました');
            }
            return response.json();
        })
        .then(data => {
            likeButton.dataset.liked = isLiked ? 'false' : 'true';

            const heart = likeButton.querySelector('i');
            heart.classList.toggle('fa-solid');
            heart.classList.toggle('fa-regular');

            document.getElementById('likes-count').textContent = data.likes_count;
        })
        .catch(error => {
            console.error(error);
            alert('いいねの処理に失敗しました。');
        });
    });
});
