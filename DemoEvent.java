import javax.swing.*;
import java.awt.event.*;
import java.awt.*;
class DemoEvent implements ActionListener
{
    JFrame f;
    JTextField t1,t2;
    JButton b;

     DemoEvent()
{
f=new JFrame();
t1=new JTextField(20);

t2=new JTextField(20);
b=new JButton("copy");
f.add(t1); f.add(b); f.add(t2);
FlowLayout fl =new FlowLayout(FlowLayout.CENTER,20,10);
f.setSize(250,350);
f.setVisible(true);
f.setLayout(fl);
f.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);

b.addActionListener(this);
}
public void actionPerformed(ActionEvent ae)
{
    String s=t1.getText();
    t2.setText(s);
}
public static void main(String[] args) {
    new DemoEvent();
}
}
