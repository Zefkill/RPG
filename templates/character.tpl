{extends file="layout.tpl"}

{block name="content"}
    <div class="card">
        <div class="card-body">
            {if isset($character)}
                <h1>{$character->getName()}</h1>

                <p>Role: {$character->getRole()}</p>

                {if $character->getRole() == 'Warrior' && $character->getRage() !== null}
                    <p class="card-text"><strong>Rage:</strong> {$character->getRage()}</p>
                {/if}

                {if $character->getRole() == 'Mage' && $character->getMana() !== null}
                    <p class="card-text"><strong>Mana:</strong> {$character->getMana()}</p>
                {/if}

                {if $character->getRole() == 'Rogue' && $character->getEnergy() !== null}
                    <p class="card-text"><strong>Energy:</strong> {$character->getEnergy()}</p>
                {/if}

                {if $character->getRole() == 'Healer' && $character->getSpirit() !== null}
                    <p class="card-text"><strong>Spirit:</strong> {$character->getSpirit()}</p>
                {/if}

                {if $character->getRole() == 'Tank' && $character->getShield() !== null}
                    <p class="card-text"><strong>Shield:</strong> {$character->getShield()}</p>
                {/if}

                <p>Health: {$character->getHealth()}</p>
                <p>Attack: {$character->getAttack()}</p>
                <p>Defense: {$character->getDefense()}</p>
                <p>Range: {$character->getRange()}</p>


                <p>Inventory Items:</p>
                <ul>
                    {foreach from=$character->getInventory()->getItems() item=item}
                        <li>{$item}</li>
                    {/foreach}
                </ul>

                <!-- New section for character summary -->
                <hr>
                <h3>Character Summary</h3>
                <p>{$character->getSummary()|escape}</p>

            {else}
                <p>Geen character geselecteerd of character niet gevonden.</p>
            {/if}
        </div>
    </div>
{/block}