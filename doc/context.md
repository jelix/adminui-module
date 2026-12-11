
Contexts
========

By default, all pages of the administration share the same sidebar, navbar and
other UI elements, configured by listening to events. Contexts allow different
parts of your application to have their own sidebar and/or navbar configuration.

A context has a name. It determines what is displayed in the navbar, sidebar,
control sidebar, etc. When no context is explicitly declared, the default context
name is `default`.


Declaring a context
-------------------

### Via controller request attributes

The simplest way to set a context is to use the `$requestAttributes` property
on a controller (Jelix 1.8.33+):

```php
class myCtrl extends jController
{
    protected $requestAttributes = array(
        'adminui.context' => 'profile',
    );

    function index()
    {
        // ...
    }
}
```

All actions in this controller will use the `profile` context.

You can also change the context dynamically within an action:

```php
function myAction()
{
    $this->requestAttributes['adminui.context'] = 'thecontext';
    // ...
}
```

### Via the response API

From anywhere in your application where you have access to the response object,
you can call `setAdminUIContext()`:

```php
jApp::coord()->response->setAdminUIContext('thecontext');
```


Context aliases
---------------

You can define aliases in your application configuration
(`app/system/mainconfig.ini.php`), so that multiple context names resolve to the
same context:

```ini
[adminui_context_aliases]
; "foo" is an alias for "home": when the context is "foo",
; it is treated as "home"
foo=home
bar=home
```

With this configuration, using context `foo` or `bar` is equivalent to using
context `home`. In listeners, `isInContext('home')`, `isInContext('foo')` and
`isInContext('bar')` will all return `true`.


Events
------

When `AdminUIResponse` generates the interface, it fires two events, in this order:

1. **`adminui.global.loading`** — allows modules to configure the interface
   elements that are common to all contexts (e.g. main navbar links, account
   menu, common sidebar entries).

2. **`adminui.context.loading`** — allows modules to finalize the interface
   configuration with elements specific to the current context (e.g.
   context-specific sidebar menus, navbar items).

Both events use a `\Jelix\AdminUI\Event` object (instead of a generic `jEvent`).
This object provides:

- `UI()`: returns the `UIManager` to configure the interface.
- `isInContext(string $context)`: returns `true` if the current context matches
  the given name (including aliases).

### Listener example

Create a listener in your module's `classes/` directory:

```php
<?php
class adminuiListener extends jEventListener
{
    protected $eventMapping = array(
        'adminui.global.loading' => 'onAdminUIGlobalLoading',
        'adminui.context.loading' => 'onAdminUIContextLoading',
    );

    /**
     * @param \Jelix\AdminUI\Event $event
     */
    function onAdminUIGlobalLoading($event)
    {
        $uim = $event->UI();

        // Configure elements common to all contexts:
        // navbar links, account menu, common sidebar entries, etc.
        $item = new \Jelix\AdminUI\NavBar\Link(jApp::urlBasePath(), 'Home');
        $uim->navbar()->addLeftItem($item);

        $uim->sidebar()->addDashboardMenuItem();
        $uim->sidebar()->addPredefinedSubMenus();
    }

    /**
     * @param \Jelix\AdminUI\Event $event
     */
    function onAdminUIContextLoading($event)
    {
        $uim = $event->UI();

        // Add sidebar entries only for the "catalog" context
        if ($event->isInContext('catalog')) {
            $menu = new \Jelix\AdminUI\SideBar\SubMenu('catalog', 'Catalog', 10);
            $menu->addLinkItem('Products', '/products', 'box');
            $menu->addLinkItem('Categories', '/categories', 'tag');
            $uim->sidebar()->addMenuItem($menu);
        }

        // Add sidebar entries only for the "users" context
        if ($event->isInContext('users')) {
            $menu = new \Jelix\AdminUI\SideBar\SubMenu('accounts', 'Accounts', 10);
            $menu->addLinkItem('User list', '/users', 'people');
            $menu->addLinkItem('Roles', '/roles', 'shield');
            $uim->sidebar()->addMenuItem($menu);
        }
    }
}
```

Declare the events in your module's `events.xml`:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<events xmlns="http://jelix.org/ns/events/1.0">
    <listener name="adminui">
        <event name="adminui.global.loading" />
        <event name="adminui.context.loading" />
    </listener>
</events>
```


Accessing the context in JavaScript
------------------------------------

The current context name is set as a `data-adminui-context` attribute on the
`<body>` tag. You can read it in JavaScript:

```javascript
const context = document.body.dataset.adminuiContext;
```
