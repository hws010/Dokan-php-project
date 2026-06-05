
<?php require("partials/heade.php") ?>

<?php require("partials/nav.php") ?>


<?php require("partials/header.php") ?>

<main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 text-white">
        <h3>user id: <?= $note['id'] ?></h3>
        <p>note: <?= htmlspecialchars($note['body']) ?></p>

        <div class="mt-6">
            <a href="/notes" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Back to notes</a>
        </div>
    </div>
</main>

<?php require("partials/foot.php") ?>
