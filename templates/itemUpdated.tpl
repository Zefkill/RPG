{extends file="layout.tpl"}

{block name="content"}
    <div class="container mt-5">
        <!-- Success Alert -->
        <div class="alert alert-success" role="alert">
            Item has been successfully updated!
        </div>

        <!-- Updated Item Details -->
        <div class="card">
            <div class="card-header">
                <h2>Updated Item Details</h2>
            </div>
            <div class="card-body">
                <p><strong>ID:</strong> {$item->getId()}</p>
                <p><strong>Name:</strong> {$item->getName()}</p>
                <p><strong>Type:</strong> {$item->getType()}</p>
                <p><strong>Value:</strong> {$item->getValue()} gold</p>
            </div>
            <div class="card-footer">
                <a href="index.php?page=listItems" class="btn btn-secondary">Back to Item List</a>
            </div>
        </div>
    </div>
{/block}