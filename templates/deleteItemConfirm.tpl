{extends file="layout.tpl"}

{block name="content"}
<div class="container mt-5">
    <!-- Warning Alert -->
    <div class="alert alert-danger" role="alert">
        Are you sure you want to delete this item? This action cannot be undone.
    </div>

    <!-- Item Details -->
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h2>Item Details</h2>
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> {$item->getId()}</p>
            <p><strong>Name:</strong> {$item->getName()}</p>
            <p><strong>Type:</strong> {$item->getType()}</p>
            <p><strong>Value:</strong> {$item->getValue()} gold</p>
        </div>
    </div>

    <!-- Confirmation Form -->
    <form action="index.php?page=deleteItemConfirmed" method="POST" class="mt-4">
        <input type="hidden" name="id" value="{$item->getId()}">
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-danger">Yes, Delete Item</button>
            <a href="index.php?page=listItems" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
{/block}