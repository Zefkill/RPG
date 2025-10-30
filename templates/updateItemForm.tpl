{extends file="layout.tpl"}

{block name="content"}
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Update Item</h2>
            </div>
            <div class="card-body">
                <form action="index.php?page=saveItemUpdate" method="post">
                    <!-- Hidden input for item ID -->
                    <input type="hidden" name="id" value="{$item->getId()}">

                    <!-- Name field -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{$item->getName()}" required>
                    </div>

                    <!-- Type dropdown -->
                    <div class="mb-3">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-select" id="type" name="type" required>
                            <option value="weapon" {if $item->getType() == 'weapon'}selected{/if}>Weapon</option>
                            <option value="armor" {if $item->getType() == 'armor'}selected{/if}>Armor</option>
                            <option value="consumable" {if $item->getType() == 'consumable'}selected{/if}>Consumable</option>
                        </select>
                    </div>

                    <!-- Value field -->
                    <div class="mb-3">
                        <label for="value" class="form-label">Value</label>
                        <input type="number" class="form-control" id="value" name="value" value="{$item->getValue()}" step="0.01" required>
                    </div>

                    <!-- Submit button -->
                    <button type="submit" class="btn btn-primary">Update Item</button>
                </form>
            </div>
        </div>
    </div>
{/block}