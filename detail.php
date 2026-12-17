<?php
$page = "detail";
include "includes/apis.php";
$blogData22 = $blogData;
$slug = $_GET['slug'] ?? null;
$selectedBlog = null;

// Find blog by slug
if (!empty($slug) && !empty($blogData22['data'])) {
    foreach ($blogData22['data'] as $blog) {
        if ($blog['slug'] === $slug) {
            $selectedBlog = $blog;
            break;
        }
    }
}


?>

<html lang="en">

<head>
    <base href="https://dpsgnext.com">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $selectedBlog ? htmlspecialchars($selectedBlog['meta_title']) : 'Blog Detail' ?></title>
    <meta name="description" content="<?= $selectedBlog ? htmlspecialchars($selectedBlog['meta_description']) : 'Blog Detail' ?>">
    <meta name="keywords" content="">

    <script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "BreadcrumbList",
  "itemListElement": [{
    "@type": "ListItem",
    "position": 1,
    "name": "Home Page",
    "item": "https://dpsgnext.com/"
  },{
    "@type": "ListItem",
    "position": 2,
    "name": "Blog",
    "item": "https://dpsgnext.com/blog"
  },{
    "@type": "ListItem",
    "position": 3,
    "name": "Post Title",
    "item": "https://dpsgnext.com/blog/post-slug"
  }]
}
</script>

    <?php include "includes/head.php" ?>
    <style>
        /* Normalize rich-text (WYSIWYG) content: restore lists/tables/links
           that Tailwind preflight strips, and fix Google-Docs-pasted markup. */
        .blog-content h1,
        .blog-content h2,
        .blog-content h3,
        .blog-content h4,
        .blog-content h5,
        .blog-content h6 {
            font-weight: 700;
            color: #2B3C6B;
            line-height: 1.35;
            margin: 0.8em 0 0.4em;
        }
        .blog-content h1 { font-size: 1.9em; }
        .blog-content h2 { font-size: 1.5em; }
        .blog-content h3 { font-size: 1.25em; }
        .blog-content h4,
        .blog-content h5,
        .blog-content h6 { font-size: 1.1em; }
        .blog-content strong,
        .blog-content b {
            font-weight: 700;
        }
        .blog-content em,
        .blog-content i {
            font-style: italic;
        }
        .blog-content p {
            margin: 0.5em 0;
        }
        .blog-content u {
            text-decoration: underline;
        }
        .blog-content ul {
            list-style: disc;
            padding-left: 2em;
            margin: 1em 0;
        }
        .blog-content ol {
            list-style: decimal;
            padding-left: 2em;
            margin: 1em 0;
        }
        .blog-content li {
            display: list-item;
            white-space: normal !important;
        }
        .blog-content li > p {
            margin: 0 !important;
        }
        .blog-content table {
            border-collapse: collapse;
            width: 100%;
            margin: 1em 0;
        }
        .blog-content td,
        .blog-content th {
            border: 1px solid #d1d5db;
            padding: 8px;
            vertical-align: top;
        }
        .blog-content img {
            max-width: 100%;
            height: auto;
        }
        .blog-content a {
            color: #1d4ed8;
            text-decoration: underline;
        }
        .blog-content blockquote {
            border-left: 4px solid #d1d5db;
            padding-left: 1em;
            margin: 1em 0;
            color: #4b5563;
        }
    </style>
</head>

<body>

    <?php include "includes/header.php"; ?>

    <div class="main relative sm:top-[20px] sm:mb-[120px] mx-0 sm:mx-2">
        <section class="mt-10 mb-10">
            <div class="xl:w-[1280px] lg:w-[1080px] sm:mx-auto mx-4 px-2">

                <?php if ($selectedBlog): ?>

                    

                    <!-- CATEGORIES -->
                    <div class="text-[#172B4D] text-[15px] tracking-[2px] mb-2">
                        CATEGORY:
                        <?php
                        $total = count($selectedBlog['categories']);
                        foreach ($selectedBlog['categories'] as $i => $cat): ?>
                            <strong><?= htmlspecialchars($cat['name']) ?><?= $i < $total - 1 ? ',' : '' ?></strong>
                        <?php endforeach; ?>
                    </div>

                    <!-- DATE -->
                    <?php
                    $date = $selectedBlog['date'] !== "0002-02-02"
                        ? $selectedBlog['date']
                        : $selectedBlog['created_at'];
                    ?>
                    <div class="text-[#172B4D] text-[15px] mb-1">
                        Published on <strong><?= date("d F Y", strtotime($date)) ?></strong>
                    </div>

                    <!-- TAGS -->
                    <div class="text-[#172B4D] text-[15px] mb-4">
                        Tags:
                        <?php
                        $total = count($selectedBlog['tag']);
                        foreach ($selectedBlog['tag'] as $i => $tag): ?>
                            <strong><?= htmlspecialchars($tag['name']) ?><?= $i < $total - 1 ? ',' : '' ?></strong>
                        <?php endforeach; ?>
                    </div>

                    <!-- MAIN TITLE -->
                    <h1 class="text-[#2B3C6B] text-[40px] font-bold leading-tight mb-4">
                        <?= htmlspecialchars($selectedBlog['main_title']) ?>
                    </h1>

                    <!-- MAIN DESCRIPTION -->
                    <div class="blog-content text-[#70747F] text-[20px] mb-10">
                        <?= $selectedBlog['main_description'] ?>
                    </div>

                    <!-- BLOG SECTIONS -->
                    <?php foreach ($selectedBlog['blogdetails'] as $detail): ?>
                        <div class="mb-12">

                            <img src="<?= $detail['image_url'] ?>"
                                alt="<?= cms_image_alt($detail, 'Blog Section Image') ?>"
                                class="w-full mb-4 rounded-[10px]" />

                            <h2 class="text-[#2B3C6B] text-[32px] md:leading-10 mt-3 font-semibold">
                                <?= htmlspecialchars($detail['title']) ?>
                            </h2>

                            <div class="blog-content w-[90%] text-[#70747F] text-[20px] mt-2">
                                <?= $detail['description'] ?>
                            </div>

                        </div>
                    <?php endforeach; ?>

                <?php else: ?>
                    <p class="text-red-600 text-lg">No blog found for this slug.</p>
                <?php endif; ?>

            </div>
        </section>
    </div>

    <?php include "includes/footer.php"; ?>
    <?php include "includes/foot.php"; ?>

</body>

</html>