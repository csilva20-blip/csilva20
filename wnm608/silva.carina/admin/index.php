
<?php

include "../lib/php/functions.php";

$empty_product = (object)[
    "id" => "",
    "sku" => "",
    "handle" => "",
    "url" => "",
    "title" => "",
    "description" => "",
    "instructions" => "",
    "category" => "",
    "collection" => "",
    "tags" => "",
    "size" => "",
    "price" => "",
    "compare_at_price" => "",
    "status" => "",
    "is_featured" => "",
    "badge" => "",
    "thumb_image_url" => "",
    "images" => "",
    "seo_title" => "",
    "meta_description" => ""
];

function productListItem($r, $o) {
    return $r.<<<HTML

        <div class="card soft">
            <div class="display-flex">
                <div class="flex-none images-thumbs">
                    <img src="img/$o->thumb_image_url">
                </div>
                <div class="flex-stretch" style="padding: 1em;">
                    $o->title
                </div>
                <div class="flex-none">
                    <a href="{$_SERVER['PHP_SELF']}?id=$o->id" class="form-button">Edit</a>
                </div>
            </div>
        </div>
HTML;
}

function showProductPage($o) {

    $id = $_GET['id'];
    $addoredit = $id == "new" ? "Add" : "Edit";
    $createorupdate = $id == "new" ? "create" : "update";
    $images = array_reduce(explode(",", $o->images), function($r, $o) {
        $o = trim($o);
        if ($o == "") return $r;
        return $r. "<img src='img/$o'>";
    }, "");

    $delete = $id == "new" ? "" :
        "<a href='{$_SERVER['PHP_SELF']}?id=$id&action=delete'>Delete</a>";

    $display = <<<HTML

        <div class="card">
            <h4>Product Information</h4>
            <div class="form-control">
                <label class="form-label" for="product-title">Title</label>
                <input class="form-input" name="product-title" id="product-title" type="text" value="$o->title" placeholder="Enter Product Title">
            </div>
            <div class="form-control">
                <label class="form-label">Description</label>
                <textarea class="form-input" id="product-description" name="product-description" placeholder="Product Description">$o->description</textarea>
            </div>
        </div>


        <div class="card">
            <h4>Media</h4>
            <div class="grid gap">

                <div class="col-xs-12 col-md-5">

                    <div class="form-control">
                        <label class="form-label" for="product-thumbnail-url">Thumbnail file name</label>
                        <input class="form-input small" name="product-thumbnail-url" id="product-thumbnail-url" type="text" value="$o->thumb_image_url" placeholder="ProductName_Thumbnail.png">
                    </div>

                    <div class="form-control">
                        <label class="form-label">Thumbnail Image</label>
                        <div class="images-thumbs ratio-1-1">
                            <img src="img/$o->thumb_image_url" alt="$o->title">
                        </div>
                    </div>

                   
                </div>

                <div class="col-xs-12 col-md-7">

                    <div class="form-control">
                        <label class="form-label" for="product-images-url">Supporting Images Urls</label>
                        <input class="form-input small" name="product-images-url" id="product-images-url" type="text" value="$o->images" placeholder="lifestyleImage001.png,lifestyleImage002.png,lifestyleImage003.png">
                    </div>

                    <div class="form-control">
                        <label class="form-label">Supporting Images</label>
                        <div class="images-thumbs">$images</div>
                    </div>

                    

        
                </div>
            </div>
        </div>


        <!-- Pricing -->

        <div class="card">

            <h4>Pricing</h4>
            <div class="grid gap">
                <div class="col-xs-12 col-md-6">
                    <div class="form-control">
                        <label class="form-label">Price</label>
                        <input class="form-input " name="product-price" id="product-price" type="text" value="&dollar;$o->price" placeholder="&dollar;0.00">
                    </div>
                </div>

                <div class="col-xs-12 col-md-6">

                    <div class="form-control">
                        <label class="form-label">Compare-at Price</label>
                        <input class="form-input " name="product-compare-price" id="product-compare-price" type="text" value="&dollar;$o->compare_at_price" placeholder="&dollar;0.00">
                    </div>

                </div>

            </div>

        </div>


        <!-- Product Details -->

        <div class="card">

            <h4>Product Details</h4>

            <div class="grid gap">

                <div class="col-xs-12 col-md-6">

                    <div class="form-control">
                        <label class="form-label">SKU</label>
                        <div>$o->sku</div>
                    </div>

                </div>

                <div class="col-xs-12 col-md-6">

                    <div class="form-control">
                        <label class="form-label">Size</label>
                        <div>$o->size</div>
                    </div>

                </div>

            </div>

            <div class="form-control">
                <label class="form-label">Instructions</label>
                <div>$o->instructions</div>
            </div>

        </div>


        <!-- Search Engine Listing -->

        <div class="card">

            <h4>Search Engine Listing</h4>

            <div class="form-control">
                <label class="form-label">SEO Title</label>
                <div>$o->seo_title</div>
            </div>

            <div class="form-control">
                <label class="form-label">Meta Description</label>
                <div>$o->meta_description</div>
            </div>

            <hr>

            <div class="form-control">
                <label class="form-label">Handle</label>
                <div>$o->handle</div>
            </div>

            <div class="form-control">
                <label class="form-label">URL</label>
                <div>$o->url</div>
            </div>

        </div>

HTML;




    $sidebar = <<<HTML

        <section class="card">

            <h4>Status</h4>

            <div class="form-control">
                <label class="form-label">Product Status</label>
                <div>$o->status</div>
            </div>

        </section>

        <section class="card">

            <h4>Product Organization</h4>

            <div class="form-control">
                <label class="form-label">Category</label>
                <div>$o->category</div>
            </div>

            <div class="form-control">
                <label class="form-label">Collection</label>
                <div>$o->collection</div>
            </div>

            <div class="form-control">
                <label class="form-label">Tags</label>
                <div>$o->tags</div>
            </div>

        </section>

        <section class="card">

            <h4>Merchandising</h4>

            <div class="form-control">
                <label class="form-label">Is Featured</label>
                <div>$o->is_featured</div>
            </div>

            <div class="form-control">
                <label class="form-label">Badge</label>
                <div>$o->badge</div>
            </div>

        </section>

HTML;


    $form = <<<HTML

        <form method="post" action="{$_SERVER['PHP_SELF']}?id=$id&action=$createorupdate">

            <nav class="card">
            	<div class="display-flex">
            		<div class="flex-none"><a href="{$_SERVER['PHP_SELF']}">Back</a></div>
            		<div class="flex-stretch"></div>
            		<div class="flex-none"><div class="form-control"> $delete</div></div>
            		<div class="flex-none"><input class="form-button" type="submit" value="Save"></div>
            	</div>
            </nav>

            <div class="card">
                <div class="grid gap">
                    <div class="col-xs-12 col-md-8">
                        <div class="form-label">
                            $addoredit Product
                        </div>
                        <h2>$o->title</h2>
                    </div>
                </div>
            </div>

            <div class="grid gap">
                <div class="col-xs-12 col-md-8">$display</div>
                <aside class="col-xs-12 col-md-4">$sidebar</aside>
            </div>
        </form>

HTML;

    echo $form;

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <title>Product Admin Page</title>

    <?php include "../sections/meta.php"; ?>

</head>

<body>

    <header>

        <div class="container display-flex">

            <div class="flex-none">
                <h1>Product Admin</h1>
            </div>

            <div class="flex-stretch"></div>

            <nav class="nav nav-flex flex-none">

                <ul>

                    <li>
                        <a href="<?= $_SERVER['PHP_SELF'] ?>">
                            Product List
                        </a>
                    </li>

                    <li>
                        <a href="<?= $_SERVER['PHP_SELF'] ?>?id=new">
                            Add New Product
                        </a>
                    </li>

                </ul>

            </nav>

        </div>

    </header>


    <div class="container">

        <?php

        if (isset($_GET['id'])) {

            showProductPage(
                $_GET['id'] == "new" ?
                    $empty_product :
                    makeQuery(makeConn(), "SELECT * FROM `products` WHERE `id`=".(int)$_GET['id'])[0]
            );

        } else {

        ?>

            <h2>Product List</h2>

            <?php

            $result = makeQuery(makeConn(), "SELECT * FROM `products`");

            echo array_reduce($result, 'productListItem', '');

            ?>

        <?php } ?>

    </div>

</body>

</html>
