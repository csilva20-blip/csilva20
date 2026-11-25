<?php

 $featuredProducts = makeQuery(makeConn(),"SELECT *
  FROM `products`
  WHERE `is_featured` = 1
  ORDER BY `date_created` DESC");

 //print_p($featuredProducts);

?>

<div class="grid gap">

	<?php foreach ($featuredProducts as $o): ?>


	<div class="col-xs-12 col-sm-6 col-md-4">
		<figure class="figure product product-overlay">
			<div class="product-media">

				<a href="product_item.php?id=<?= $o->id ?>"><img src="img/<?= $o->thumb_image_url ?>" alt=""></a>


				<button type="button" class="form-button add-to-cart">Add to cart</button>
			</div>
			<figcaption>
				<div class="caption-body">
					<h4>

						<a href="product_item.html"><?= htmlspecialchars($o->title) ?></a>

					</h4>
					<small class="form-text-helper"><?= htmlspecialchars($o->category) ?></small>
					<div class="product-small"><span class="product-size-oz"><?= htmlspecialchars($o->size) ?></span><span class="product-price"><?= htmlspecialchars($o->price) ?></span></div>
				</div>
			</figcaption>
		</figure>
	</div>

	<?php endforeach; ?>

</div>