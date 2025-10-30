{extends file="layout.tpl"}

{block name="content"}
    <div class="container mt-5">
        <div class="alert alert-success" role="alert">
            Item successfully created!
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Item Details</h4>
            </div>
            <div class="card-body">
                <p><strong>ID:</strong> {$item->getId()}</p>
                <p><strong>Name:</strong> {$item->getName()}</p>
                <p><strong>Type:</strong> {$item->getType()}</p>
                <p><strong>Value:</strong> {$item->getValue()} gold</p>
            </div>
        </div>
        <div class="mt-3">
            <a href="index.php?page=createItem" class="btn btn-primary">Create Another Item</a>
            <a href="index.php" class="btn btn-secondary">Back to Home</a>
        </div>
    </div>
{/block}