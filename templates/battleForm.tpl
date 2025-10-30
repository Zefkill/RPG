{extends file="layout.tpl"}

{block name="content"}
    <div class="container mt-5">
        <h2>Battle Arena</h2>
        <form action="index.php?page=startBattle" method="post">
            <div class="mb-3">
                <label for="character1" class="form-label">Choose Character 1</label>
                <select class="form-select" id="character1" name="character1" required>
                    <option value="">Select Character</option>
                    {foreach from=$characters item=character}
                        <option value="{$character->getName()}">{$character->getName()}</option>
                    {/foreach}
                </select>
            </div>

            <div class="mb-3">
                <label for="character2" class="form-label">Choose Character 2</label>
                <select class="form-select" id="character2" name="character2" required>
                    <option value="">Select Character</option>
                    {foreach from=$characters item=character}
                        <option value="{$character->getName()}">{$character->getName()}</option>
                    {/foreach}
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Start Battle</button>
        </form>
    </div>
{/block}